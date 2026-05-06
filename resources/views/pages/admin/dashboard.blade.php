<x-app-layout>
    <x-slot name="header">Admin Panel</x-slot>

    @php
        $ticketStats = [
            'total' => \App\Models\SupportTicket::count(),
            'open' => \App\Models\SupportTicket::where('status', 'open')->count(),
            'in_progress' => \App\Models\SupportTicket::where('status', 'in_progress')->count(),
            'urgent' => \App\Models\SupportTicket::where('priority', 'urgent')->count(),
        ];

        $latestTickets = \App\Models\SupportTicket::with('user')
            ->withCount('replies')
            ->latest()
            ->limit(5)
            ->get();

        $userStats = [
            'total' => \App\Models\User::count(),
            'admins' => \App\Models\User::where('is_admin', true)->count(),
            'today' => \App\Models\User::whereDate('created_at', now()->toDateString())->count(),
        ];

        $statusLabels = [
            'open' => 'Açık',
            'in_progress' => 'İşlemde',
            'answered' => 'Yanıtlandı',
            'closed' => 'Kapatıldı',
        ];
    @endphp

    @once
    <style>
        .admin-home {
            --panel: rgba(255, 255, 255, 0.92);
            --panel-soft: rgba(248, 250, 252, 0.88);
            --border: rgba(226, 232, 240, 0.9);
            --text: #0f172a;
            --muted: #64748b;
            color: var(--text);
        }

        .dark .admin-home {
            --panel: rgba(28, 25, 23, 0.84);
            --panel-soft: rgba(12, 10, 9, 0.38);
            --border: rgba(87, 83, 78, 0.74);
            --text: #fafaf9;
            --muted: #a8a29e;
        }

        .admin-home-hero {
            position: relative;
            overflow: hidden;
            border-radius: 30px;
            padding: 28px;
            color: #fff;
            background:
                radial-gradient(circle at top left, rgba(255,255,255,.32), transparent 32%),
                radial-gradient(circle at 85% 20%, rgba(34,211,238,.26), transparent 28%),
                linear-gradient(135deg, #312e81 0%, #7c3aed 45%, #111827 100%);
            box-shadow: 0 24px 60px rgba(79, 70, 229, 0.28);
        }

        .admin-home-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .dark .admin-home-card {
            box-shadow: 0 18px 45px rgba(0,0,0,.28);
        }

        .admin-metric {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 18px;
        }
    </style>
    @endonce

    <div class="admin-home space-y-6 pb-10">
        <section class="admin-home-hero">
            <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-3 py-1 text-xs font-semibold text-white/90 backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                        Premium Admin Workspace
                    </div>
                    <h1 class="text-3xl font-black tracking-tight sm:text-4xl">Kontrol Merkezi</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-white/75">
                        Destek talepleri, kullanıcı durumu ve operasyonel öncelikleri tek, net ve modern bir panelden yönetin.
                    </p>
                </div>
                <a href="{{ route('admin.support.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-2xl border border-white/20 bg-white px-5 py-3 text-sm font-black text-violet-700 shadow-xl shadow-black/10 transition hover:bg-violet-50">
                    Destek Taleplerine Git
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>
            </div>
        </section>

        <section class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach([
                ['label' => 'Toplam Talep', 'value' => $ticketStats['total'], 'color' => 'text-slate-900 dark:text-white'],
                ['label' => 'Açık Talep', 'value' => $ticketStats['open'], 'color' => 'text-sky-600 dark:text-sky-300'],
                ['label' => 'İşlemde', 'value' => $ticketStats['in_progress'], 'color' => 'text-amber-600 dark:text-amber-300'],
                ['label' => 'Acil', 'value' => $ticketStats['urgent'], 'color' => 'text-red-600 dark:text-red-300'],
            ] as $metric)
                <div class="admin-metric">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-400 dark:text-stone-500">{{ $metric['label'] }}</p>
                    <p class="mt-2 text-3xl font-black tabular-nums {{ $metric['color'] }}">{{ $metric['value'] }}</p>
                </div>
            @endforeach
        </section>

        <section class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
            <div class="admin-home-card">
                <div class="border-b border-slate-200/80 bg-slate-50/80 px-5 py-4 dark:border-stone-700/70 dark:bg-stone-900/35">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white">Son Destek Talepleri</h2>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-stone-400">En yeni 5 talep ve hızlı erişim.</p>
                        </div>
                        <a href="{{ route('admin.support.index') }}" class="text-xs font-black text-violet-600 hover:text-violet-500 dark:text-violet-300">Tümünü Gör</a>
                    </div>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-stone-700/60">
                    @forelse($latestTickets as $ticket)
                        <a href="{{ route('admin.support.index', ['ticket' => $ticket->id]) }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-violet-50/70 dark:hover:bg-violet-900/15">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-700 text-xs font-black text-white shadow-md shadow-violet-500/20">
                                {{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-slate-800 dark:text-stone-100">{{ $ticket->subject }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-400 dark:text-stone-500">{{ $ticket->user->name }} • {{ $ticket->replies_count }} yanıt</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-black text-slate-600 dark:bg-stone-700 dark:text-stone-300">
                                {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                            </span>
                        </a>
                    @empty
                        <div class="px-5 py-12 text-center">
                            <p class="text-sm font-semibold text-slate-500 dark:text-stone-400">Henüz destek talebi yok.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-home-card p-5">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-stone-500">Kullanıcılar</p>
                    <div class="mt-4 grid grid-cols-3 gap-2">
                        <div class="rounded-2xl bg-slate-50 p-3 text-center dark:bg-stone-900/40">
                            <p class="text-xl font-black text-slate-900 dark:text-white">{{ $userStats['total'] }}</p>
                            <p class="text-[10px] font-bold text-slate-400 dark:text-stone-500">Toplam</p>
                        </div>
                        <div class="rounded-2xl bg-violet-50 p-3 text-center dark:bg-violet-900/20">
                            <p class="text-xl font-black text-violet-700 dark:text-violet-300">{{ $userStats['admins'] }}</p>
                            <p class="text-[10px] font-bold text-violet-400">Admin</p>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-3 text-center dark:bg-emerald-900/20">
                            <p class="text-xl font-black text-emerald-700 dark:text-emerald-300">{{ $userStats['today'] }}</p>
                            <p class="text-[10px] font-bold text-emerald-400">Bugün</p>
                        </div>
                    </div>
                </div>

                <div class="admin-home-card p-5">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-stone-500">Hızlı Aksiyonlar</p>
                    <div class="mt-4 space-y-2">
                        <a href="{{ route('admin.support.index') }}" class="flex items-center justify-between rounded-2xl bg-violet-50 px-4 py-3 text-sm font-black text-violet-700 transition hover:bg-violet-100 dark:bg-violet-900/20 dark:text-violet-300 dark:hover:bg-violet-900/30">
                            Destek Kuyruğu
                            <span>→</span>
                        </a>
                        <a href="{{ route('dashboard') }}" class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-100 dark:bg-stone-900/40 dark:text-stone-200 dark:hover:bg-stone-700/60">
                            Uygulama Paneli
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </aside>
        </section>
    </div>
</x-app-layout>
