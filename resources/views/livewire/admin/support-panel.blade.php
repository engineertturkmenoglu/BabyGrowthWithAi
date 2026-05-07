@once
<style>
    .support-admin {
        --panel: rgba(255, 255, 255, 0.92);
        --panel-soft: rgba(248, 250, 252, 0.88);
        --border: rgba(226, 232, 240, 0.92);
        --muted: #64748b;
        --text: #0f172a;
        --shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        color: var(--text);
    }

    .dark .support-admin {
        --panel: rgba(28, 25, 23, 0.84);
        --panel-soft: rgba(12, 10, 9, 0.38);
        --border: rgba(87, 83, 78, 0.75);
        --muted: #a8a29e;
        --text: #fafaf9;
        --shadow: 0 18px 45px rgba(0, 0, 0, 0.32);
    }

    .support-admin-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 24px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .support-admin-hero {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        padding: 24px;
        color: #fff;
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.32), transparent 30%),
            linear-gradient(135deg, #4f46e5 0%, #7c3aed 48%, #0f172a 100%);
        box-shadow: 0 22px 50px rgba(79, 70, 229, 0.28);
    }

    .support-admin-hero::after {
        content: "";
        position: absolute;
        inset: auto -80px -110px auto;
        width: 260px;
        height: 260px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.13);
    }

    .support-admin-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
    }

    .support-stat {
        min-height: 94px;
        padding: 16px;
        border-radius: 20px;
        border: 1px solid var(--border);
        background: var(--panel);
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }

    .dark .support-stat {
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.18);
    }

    .support-stat-icon {
        width: 34px;
        height: 34px;
        border-radius: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .support-admin-control {
        border: 1px solid var(--border);
        background: var(--panel);
        color: var(--text);
        border-radius: 16px;
        min-height: 44px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
    }

    .support-admin-control:focus {
        outline: none;
        border-color: rgba(124, 58, 237, 0.72);
        box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.16);
    }

    .support-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .support-table th {
        padding: 14px 16px;
        background: var(--panel-soft);
        color: var(--muted);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        text-align: left;
    }

    .support-table td {
        padding: 15px 16px;
        border-top: 1px solid rgba(226, 232, 240, 0.72);
        vertical-align: middle;
    }

    .dark .support-table td {
        border-top-color: rgba(87, 83, 78, 0.58);
    }

    .support-row {
        cursor: pointer;
        transition: background-color 0.18s ease, transform 0.18s ease;
    }

    .support-row:focus-visible {
        outline: 2px solid rgba(124, 58, 237, 0.55);
        outline-offset: 2px;
    }

    .support-row:hover {
        background: rgba(124, 58, 237, 0.055);
    }

    .dark .support-row:hover {
        background: rgba(124, 58, 237, 0.13);
    }

    .support-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 11px;
        line-height: 1;
        font-weight: 800;
        white-space: nowrap;
    }

    .support-dot {
        width: 7px;
        height: 7px;
        border-radius: 999px;
    }

    .status-open { background: rgba(14, 165, 233, 0.12); color: #0369a1; }
    .status-in_progress { background: rgba(245, 158, 11, 0.14); color: #a16207; }
    .status-answered { background: rgba(16, 185, 129, 0.14); color: #047857; }
    .status-closed { background: rgba(100, 116, 139, 0.13); color: #475569; }
    .priority-low { background: rgba(100, 116, 139, 0.12); color: #64748b; }
    .priority-normal { background: rgba(59, 130, 246, 0.13); color: #1d4ed8; }
    .priority-high { background: rgba(245, 158, 11, 0.14); color: #a16207; }
    .priority-urgent { background: rgba(239, 68, 68, 0.14); color: #b91c1c; }

    .dark .status-open { color: #7dd3fc; }
    .dark .status-in_progress { color: #fcd34d; }
    .dark .status-answered { color: #6ee7b7; }
    .dark .status-closed { color: #cbd5e1; }
    .dark .priority-low { color: #cbd5e1; }
    .dark .priority-normal { color: #93c5fd; }
    .dark .priority-high { color: #fcd34d; }
    .dark .priority-urgent { color: #fca5a5; }

    .conversation-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 14px 35px rgba(15, 23, 42, 0.06);
    }

    .conversation-head {
        background: var(--panel-soft);
        border-bottom: 1px solid var(--border);
        padding: 14px 18px;
    }

    @media (max-width: 760px) {
        .support-admin-hero {
            padding: 20px;
        }

        .support-table-wrap {
            display: none;
        }
    }

    @media (min-width: 761px) {
        .support-mobile-list {
            display: none;
        }
    }
</style>
@endonce

@php
    $statusLabels = [
        'open' => 'Açık',
        'in_progress' => 'İşlemde',
        'answered' => 'Yanıtlandı',
        'closed' => 'Kapatıldı',
    ];

    $priorityLabels = [
        'low' => 'Düşük',
        'normal' => 'Normal',
        'high' => 'Yüksek',
        'urgent' => 'Acil',
    ];

    $statCards = [
        ['label' => 'Toplam Talep', 'value' => $stats['total'], 'hint' => 'Tüm kayıtlar', 'tone' => 'slate', 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5A3.375 3.375 0 0010.125 2.25h-4.5A2.625 2.625 0 003 4.875v14.25A2.625 2.625 0 005.625 21h8.25'],
        ['label' => 'Açık', 'value' => $stats['open'], 'hint' => 'Yanıt bekliyor', 'tone' => 'sky', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'İşlemde', 'value' => $stats['in_progress'], 'hint' => 'Takipte', 'tone' => 'amber', 'icon' => 'M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7'],
        ['label' => 'Yanıtlandı', 'value' => $stats['answered'], 'hint' => 'Kullanıcıda', 'tone' => 'emerald', 'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Kapatıldı', 'value' => $stats['closed'], 'hint' => 'Tamamlandı', 'tone' => 'stone', 'icon' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];

    $toneClasses = [
        'slate' => ['icon' => 'bg-slate-100 text-slate-600 dark:bg-slate-700/70 dark:text-slate-200', 'text' => 'text-slate-900 dark:text-white'],
        'sky' => ['icon' => 'bg-sky-100 text-sky-600 dark:bg-sky-900/45 dark:text-sky-300', 'text' => 'text-sky-600 dark:text-sky-300'],
        'amber' => ['icon' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/45 dark:text-amber-300', 'text' => 'text-amber-600 dark:text-amber-300'],
        'emerald' => ['icon' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/45 dark:text-emerald-300', 'text' => 'text-emerald-600 dark:text-emerald-300'],
        'stone' => ['icon' => 'bg-stone-100 text-stone-500 dark:bg-stone-700/70 dark:text-stone-300', 'text' => 'text-stone-500 dark:text-stone-300'],
    ];
@endphp

<div class="support-admin space-y-6 pb-10"
     x-data
     x-init="$wire.on('clear-ticket-query', () => {
        const url = new URL(window.location);
        url.searchParams.delete('ticket');
        window.history.replaceState({}, '', url);
     })">
    @if($view === 'list')
        <section class="support-admin-hero">
            <div class="relative z-10 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-3 py-1 text-xs font-semibold text-white/90 backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                        Admin Destek Merkezi
                    </div>
                    <h2 class="text-3xl font-black tracking-tight sm:text-4xl">Destek Talepleri</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-white/75">
                        Kullanıcı sorunlarını öncelik, durum ve konuşma geçmişiyle tek panelden takip edin.
                    </p>
                </div>
                <div class="grid grid-cols-3 gap-2 rounded-2xl border border-white/15 bg-white/12 p-2 backdrop-blur">
                    <div class="rounded-xl bg-white/12 px-4 py-3">
                        <p class="text-2xl font-black tabular-nums">{{ $stats['open'] }}</p>
                        <p class="text-[11px] font-semibold text-white/65">Açık</p>
                    </div>
                    <div class="rounded-xl bg-white/12 px-4 py-3">
                        <p class="text-2xl font-black tabular-nums">{{ $stats['in_progress'] }}</p>
                        <p class="text-[11px] font-semibold text-white/65">İşlemde</p>
                    </div>
                    <div class="rounded-xl bg-white/12 px-4 py-3">
                        <p class="text-2xl font-black tabular-nums">{{ $stats['answered'] }}</p>
                        <p class="text-[11px] font-semibold text-white/65">Yanıtlı</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="support-admin-stats">
            @foreach($statCards as $card)
                @php $tone = $toneClasses[$card['tone']]; @endphp
                <div class="support-stat">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-slate-400 dark:text-stone-500">{{ $card['label'] }}</p>
                            <p class="mt-2 text-3xl font-black tabular-nums {{ $tone['text'] }}">{{ $card['value'] }}</p>
                        </div>
                        <div class="support-stat-icon {{ $tone['icon'] }}">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-xs font-medium text-slate-400 dark:text-stone-500">{{ $card['hint'] }}</p>
                </div>
            @endforeach
        </section>

        <section class="support-admin-card">
            <div class="border-b border-slate-200/80 bg-slate-50/80 p-4 dark:border-stone-700/70 dark:bg-stone-900/35 sm:p-5">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Talep Kuyruğu</h3>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-stone-400">En yeni talepler üstte listelenir. Bir satıra tıklayarak detayı açıp yanıt verebilirsiniz.</p>
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <div class="relative min-w-[240px] flex-1">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400 dark:text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                            </svg>
                            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Kullanıcı, e-posta veya konu ara..."
                                   class="support-admin-control w-full py-2.5 pl-9 pr-4 text-sm">
                        </div>
                        <select wire:model.live="filterStatus" class="support-admin-control px-3 py-2.5 text-sm font-semibold">
                            <option value="">Tüm Durumlar</option>
                            <option value="open">Açık</option>
                            <option value="in_progress">İşlemde</option>
                            <option value="answered">Yanıtlandı</option>
                            <option value="closed">Kapatıldı</option>
                        </select>
                        <select wire:model.live="filterPriority" class="support-admin-control px-3 py-2.5 text-sm font-semibold">
                            <option value="">Tüm Öncelikler</option>
                            <option value="low">Düşük</option>
                            <option value="normal">Normal</option>
                            <option value="high">Yüksek</option>
                            <option value="urgent">Acil</option>
                        </select>
                    </div>
                </div>
            </div>

            @if($tickets->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-stone-700 dark:text-stone-400">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-700 dark:text-stone-200">Talep bulunamadı</p>
                    <p class="mt-1 text-xs text-slate-400 dark:text-stone-500">Arama veya filtreleri temizlemeyi deneyin.</p>
                </div>
            @else
                <div class="support-table-wrap overflow-x-auto">
                    <table class="support-table">
                        <thead>
                            <tr>
                                <th style="width: 74px;">ID</th>
                                <th>Kullanıcı</th>
                                <th>Konu</th>
                                <th>Durum</th>
                                <th>Öncelik</th>
                                <th>Son Aktivite</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $ticket)
                                @php
                                    $isNew = ! $ticket->last_replied_at && $ticket->status === 'open';
                                    $status = $statusLabels[$ticket->status] ?? $ticket->status;
                                    $priority = $priorityLabels[$ticket->priority] ?? $ticket->priority;
                                @endphp
                                <tr wire:click="openTicket({{ $ticket->id }})" wire:key="ticket-row-{{ $ticket->id }}" class="support-row" tabindex="0"
                                    role="button"
                                    wire:keydown.enter="openTicket({{ $ticket->id }})">
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-xs font-bold text-slate-400 dark:text-stone-500">#{{ $ticket->id }}</span>
                                            @if($isNew)
                                                <span class="h-2 w-2 rounded-full bg-sky-500 shadow-sm shadow-sky-500/40"></span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-indigo-700 text-xs font-black text-white shadow-md shadow-violet-500/20">
                                                {{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-bold text-slate-800 dark:text-stone-100">{{ $ticket->user->name }}</p>
                                                <p class="truncate text-[11px] text-slate-400 dark:text-stone-500">{{ $ticket->user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="max-w-sm truncate text-sm font-semibold text-slate-700 dark:text-stone-200">{{ $ticket->subject }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-400 dark:text-stone-500">{{ $ticket->replies_count }} yanıt</p>
                                    </td>
                                    <td>
                                        <span class="support-badge status-{{ $ticket->status }}">
                                            <span class="support-dot {{ $ticket->status === 'open' ? 'bg-sky-500' : ($ticket->status === 'in_progress' ? 'bg-amber-500' : ($ticket->status === 'answered' ? 'bg-emerald-500' : 'bg-slate-400')) }}"></span>
                                            {{ $status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="support-badge priority-{{ $ticket->priority }}">{{ $priority }}</span>
                                    </td>
                                    <td>
                                        <p class="text-xs font-semibold text-slate-500 dark:text-stone-400">{{ $ticket->last_replied_at ? $ticket->last_replied_at->diffForHumans() : $ticket->created_at->diffForHumans() }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-400 dark:text-stone-500">{{ $ticket->created_at->format('d M Y') }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="support-mobile-list space-y-3 p-4">
                    @foreach($tickets as $ticket)
                        <button wire:click="openTicket({{ $ticket->id }})" wire:key="ticket-mobile-{{ $ticket->id }}"
                                class="w-full rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm dark:border-stone-700 dark:bg-stone-800">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-bold text-slate-800 dark:text-stone-100">{{ $ticket->subject }}</p>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-stone-400">{{ $ticket->user->name }} • {{ $ticket->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-1">
                                    <span class="support-badge status-{{ $ticket->status }}">{{ $statusLabels[$ticket->status] ?? $ticket->status }}</span>
                                    <span class="support-badge priority-{{ $ticket->priority }}">{{ $priorityLabels[$ticket->priority] ?? $ticket->priority }}</span>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>

                <div class="border-t border-slate-200/80 px-4 py-3 dark:border-stone-700/70">
                    {{ $tickets->links() }}
                </div>
            @endif
        </section>
    @elseif($view === 'detail' && $activeTicket)
        @php
            $status = $statusLabels[$activeTicket->status] ?? $activeTicket->status;
            $priority = $priorityLabels[$activeTicket->priority] ?? $activeTicket->priority;
        @endphp

        @if(session('admin_support_success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-200" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                {{ session('admin_support_success') }}
            </div>
        @endif

        @if(session('admin_support_error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 dark:border-red-800/60 dark:bg-red-950/40 dark:text-red-200" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)">
                {{ session('admin_support_error') }}
            </div>
        @endif

        <div class="flex items-start gap-3">
            <button wire:click="goBack"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:bg-slate-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-400 dark:hover:bg-stone-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </button>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-bold text-slate-400 dark:text-stone-500">#{{ $activeTicket->id }}</span>
                    <span class="support-badge status-{{ $activeTicket->status }}">{{ $status }}</span>
                    <span class="support-badge priority-{{ $activeTicket->priority }}">{{ $priority }}</span>
                </div>
                <h2 class="mt-2 text-2xl font-black tracking-tight text-slate-900 dark:text-white">{{ $activeTicket->subject }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-stone-400">{{ $activeTicket->user->name }} • {{ $activeTicket->user->email }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
            <div class="space-y-4">
                <div class="conversation-card">
                    <div class="conversation-head">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-slate-500 to-slate-800 text-xs font-black text-white">
                                {{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800 dark:text-stone-100">{{ $activeTicket->user->name }}</p>
                                <p class="text-[11px] text-slate-400 dark:text-stone-500">{{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-stone-300">{{ $activeTicket->message }}</p>
                    </div>
                </div>

                @foreach($replies as $reply)
                    <div class="conversation-card {{ $reply->is_admin ? 'border-violet-200 dark:border-violet-700/60' : '' }}">
                        <div class="conversation-head {{ $reply->is_admin ? 'bg-violet-50/80 dark:bg-violet-900/25' : '' }}">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-black text-white {{ $reply->is_admin ? 'bg-gradient-to-br from-violet-500 to-indigo-700 shadow-md shadow-violet-500/20' : 'bg-gradient-to-br from-slate-500 to-slate-800' }}">
                                    {{ $reply->is_admin ? 'A' : mb_strtoupper(mb_substr($reply->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-bold {{ $reply->is_admin ? 'text-violet-700 dark:text-violet-300' : 'text-slate-800 dark:text-stone-100' }}">
                                            {{ $reply->is_admin ? 'Destek Ekibi' : $reply->user->name }}
                                        </p>
                                        @if($reply->is_admin)
                                            <span class="rounded-full bg-violet-100 px-2 py-0.5 text-[10px] font-bold text-violet-700 dark:bg-violet-900/50 dark:text-violet-300">Admin</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-slate-400 dark:text-stone-500">{{ $reply->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-5">
                            <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-stone-300">{{ $reply->message }}</p>
                        </div>
                    </div>
                @endforeach

                @if($activeTicket->status !== 'closed')
                    <div class="conversation-card">
                        <div class="conversation-head flex items-center justify-between gap-3">
                            <p class="text-sm font-bold text-slate-800 dark:text-stone-100">Admin Yanıtı</p>
                            @if($templates->isNotEmpty())
                                <div x-data="{ open: false }" class="relative">
                                    <button type="button" @click="open = !open"
                                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50 dark:border-stone-600 dark:bg-stone-800 dark:text-stone-300">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        Hazır Yanıt
                                    </button>
                                    <div x-show="open" @click.outside="open = false" x-transition
                                         class="absolute right-0 top-full z-20 mt-2 w-72 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl dark:border-stone-700 dark:bg-stone-800">
                                        <div class="max-h-72 overflow-y-auto p-1.5">
                                            @foreach($templates as $template)
                                                <button type="button"
                                                        @click="$wire.applyTemplate({{ $template->id }}); open = false"
                                                        class="block w-full rounded-xl px-3 py-2 text-left text-xs font-semibold text-slate-700 transition hover:bg-violet-50 dark:text-stone-200 dark:hover:bg-violet-900/30">
                                                    <p class="truncate font-bold">{{ $template->title }}</p>
                                                    <p class="mt-0.5 truncate text-[10px] font-medium text-slate-400 dark:text-stone-500">{{ \Illuminate\Support\Str::limit($template->body, 60) }}</p>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            <textarea wire:model="replyMessage" rows="5" placeholder="Kullanıcıya net, kısa ve çözüm odaklı bir yanıt yazın..."
                                      class="support-admin-control w-full resize-none px-4 py-3 text-sm"></textarea>
                            @error('replyMessage')
                                <p class="mt-2 text-xs font-semibold text-red-500">{{ $message }}</p>
                            @enderror
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                <button x-data
                                        @click="if (confirm('Talebi kapatmak istediğinize emin misiniz?')) $wire.closeTicket()"
                                        type="button"
                                        class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50 dark:border-stone-600 dark:bg-stone-800 dark:text-stone-300 dark:hover:bg-stone-700">
                                    Talebi Kapat
                                </button>
                                <button wire:click="sendReply" type="button"
                                        class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/25 transition hover:from-violet-500 hover:to-indigo-500">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                                    </svg>
                                    Yanıtı Gönder
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/80 px-5 py-4 text-center dark:border-stone-600 dark:bg-stone-800/40">
                        <p class="text-sm font-semibold text-slate-600 dark:text-stone-400">Bu talep kapalıdır. Yanıt eklenemez.</p>
                        <button wire:click="reopenTicket" type="button"
                                class="mt-3 inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-violet-500">
                            Talebi Yeniden Aç
                        </button>
                    </div>
                @endif

                {{-- Internal notes (admin only) --}}
                <div class="conversation-card border-amber-200 dark:border-amber-700/40">
                    <div class="conversation-head bg-amber-50/70 dark:bg-amber-900/15">
                        <div class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <p class="text-sm font-bold text-amber-800 dark:text-amber-200">İç Notlar</p>
                            <span class="rounded-full bg-amber-200 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-900/60 dark:text-amber-200">Sadece Admin</span>
                        </div>
                    </div>
                    <div class="p-5 space-y-3">
                        @forelse($internalNotes as $note)
                            <div class="rounded-xl border border-amber-100 bg-amber-50/50 p-3 dark:border-amber-900/40 dark:bg-amber-900/10">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <p class="text-xs font-bold text-amber-900 dark:text-amber-200">{{ $note->user->name ?? 'Admin' }}</p>
                                            <p class="text-[10px] text-amber-700/70 dark:text-amber-300/70">{{ $note->created_at->diffForHumans() }}</p>
                                        </div>
                                        <p class="mt-1.5 whitespace-pre-wrap text-xs leading-6 text-slate-700 dark:text-stone-200">{{ $note->body }}</p>
                                    </div>
                                    <button x-data
                                            @click="if (confirm('Bu notu silmek istediğinize emin misiniz?')) $wire.deleteInternalNote({{ $note->id }})"
                                            type="button"
                                            class="shrink-0 rounded-lg p-1.5 text-amber-600 transition hover:bg-amber-100 dark:hover:bg-amber-900/30" title="Sil">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-amber-700/80 dark:text-amber-300/70">Henüz iç not yok. Aşağıdan ilk notu ekleyin.</p>
                        @endforelse

                        <div class="border-t border-amber-100 pt-3 dark:border-amber-900/40">
                            <textarea wire:model="internalNote" rows="2" placeholder="İç not (sadece admin görür)..."
                                      class="support-admin-control w-full resize-none px-3 py-2 text-xs"></textarea>
                            @error('internalNote')
                                <p class="mt-1 text-[11px] font-semibold text-red-500">{{ $message }}</p>
                            @enderror
                            <div class="mt-2 flex justify-end">
                                <button wire:click="addInternalNote" type="button"
                                        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-amber-500">
                                    Not Ekle
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="space-y-4">
                <div class="support-admin-card p-5">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-stone-500">Talep Yönetimi</p>
                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-600 dark:text-stone-300">Durum</label>
                            <select wire:model.live="newStatus" wire:change="updateStatus" class="support-admin-control w-full px-3 py-2.5 text-sm font-semibold">
                                <option value="open">Açık</option>
                                <option value="in_progress">İşlemde</option>
                                <option value="answered">Yanıtlandı</option>
                                <option value="closed">Kapatıldı</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-600 dark:text-stone-300">Öncelik</label>
                            <select wire:model.live="newPriority" wire:change="updatePriority" class="support-admin-control w-full px-3 py-2.5 text-sm font-semibold">
                                <option value="low">Düşük</option>
                                <option value="normal">Normal</option>
                                <option value="high">Yüksek</option>
                                <option value="urgent">Acil</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="support-admin-card">
                    <div class="border-b border-slate-200/80 bg-slate-50/80 px-5 py-4 dark:border-stone-700/70 dark:bg-stone-900/35">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-stone-500">Kullanıcı</p>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-700 text-sm font-black text-white shadow-md shadow-violet-500/20">
                                {{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-black text-slate-800 dark:text-stone-100">{{ $activeTicket->user->name }}</p>
                                <p class="truncate text-xs text-slate-400 dark:text-stone-500">{{ $activeTicket->user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="support-admin-card">
                    <div class="divide-y divide-slate-200/80 dark:divide-stone-700/70">
                        <div class="flex items-center justify-between px-5 py-4">
                            <span class="text-xs font-semibold text-slate-500 dark:text-stone-400">Oluşturulma</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-stone-200">{{ $activeTicket->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-4">
                            <span class="text-xs font-semibold text-slate-500 dark:text-stone-400">Son Yanıt</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-stone-200">{{ $activeTicket->last_replied_at ? $activeTicket->last_replied_at->diffForHumans() : 'Yok' }}</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-4">
                            <span class="text-xs font-semibold text-slate-500 dark:text-stone-400">Yanıt Sayısı</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-stone-200">{{ $replies->count() }}</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    @endif
</div>
