<div>
@php
    $statusLabels = ['open' => 'Açık', 'in_progress' => 'İşlemde', 'answered' => 'Yanıtlandı', 'closed' => 'Kapatıldı'];
    $statusTone = ['open' => 'sky', 'in_progress' => 'amber', 'answered' => 'emerald', 'closed' => 'slate'];
    $maxSignup = max(1, collect($signupSeries)->max('value'));
    $maxTicket = max(1, collect($ticketSeries)->max('value'));
@endphp

<x-admin-shell title="Kontrol Merkezi" subtitle="Sistem durumu, destek ve kullanıcı operasyonları tek panelden.">
    <x-slot:actions>
        <a href="{{ route('admin.users.index') }}" class="ax-btn" style="background: rgba(255,255,255,.12); color: #fff; border-color: rgba(255,255,255,.3);">
            Kullanıcılar
        </a>
        <a href="{{ route('admin.support.index') }}" class="ax-btn ax-btn-secondary">
            Talep Kuyruğu
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
        </a>
    </x-slot:actions>

    <div class="space-y-6">
        {{-- Ticket metrics --}}
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="ax-stat">
                <p class="ax-stat-label">Toplam Talep</p>
                <p class="ax-stat-value">{{ $ticketStats['total'] }}</p>
            </div>
            <div class="ax-stat">
                <p class="ax-stat-label">Açık</p>
                <p class="ax-stat-value" style="color: #0284c7;">{{ $ticketStats['open'] }}</p>
            </div>
            <div class="ax-stat">
                <p class="ax-stat-label">İşlemde</p>
                <p class="ax-stat-value" style="color: #d97706;">{{ $ticketStats['in_progress'] }}</p>
            </div>
            <div class="ax-stat">
                <p class="ax-stat-label">Acil</p>
                <p class="ax-stat-value" style="color: #dc2626;">{{ $ticketStats['urgent'] }}</p>
            </div>
        </div>

        {{-- System overview --}}
        <div class="ax-card p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-sm font-black text-slate-900 dark:text-slate-50">Sistem Geneli</h2>
                <span class="ax-badge ax-badge-emerald">Anlık</span>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach([
                    ['Bebek Profilleri', $systemStats['babies']],
                    ['AI Sohbet', $systemStats['ai_conversations']],
                    ['AI Mesaj', $systemStats['ai_messages']],
                    ['Bugünkü Talep', $systemStats['tickets_today']],
                    ['Ort. Yanıt (sa)', $systemStats['avg_response_hours'] ?? '—'],
                ] as [$lbl, $val])
                    <div class="ax-card-soft p-4 text-center">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $lbl }}</p>
                        <p class="mt-2 text-xl font-black tabular-nums text-slate-900 dark:text-slate-100 sm:text-2xl">{{ $val }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div class="ax-card p-5">
                <div class="mb-4 flex items-baseline justify-between">
                    <div>
                        <h3 class="text-sm font-black text-slate-900 dark:text-slate-50">Yeni Kayıtlar</h3>
                        <p class="mt-0.5 text-xs text-slate-400">Son 7 gün</p>
                    </div>
                    <span class="ax-badge ax-badge-violet">+{{ collect($signupSeries)->sum('value') }}</span>
                </div>
                <div class="flex h-32 items-end justify-between gap-2">
                    @foreach($signupSeries as $point)
                        <div class="flex flex-1 flex-col items-center justify-end gap-1.5">
                            <span class="text-[10px] font-bold tabular-nums text-slate-400">{{ $point['value'] }}</span>
                            <div class="w-full rounded-t-md bg-gradient-to-t from-violet-500 to-indigo-400 transition-all hover:brightness-110" style="height: {{ max(4, ($point['value'] / $maxSignup) * 100) }}%"></div>
                            <span class="text-[10px] font-medium text-slate-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="ax-card p-5">
                <div class="mb-4 flex items-baseline justify-between">
                    <div>
                        <h3 class="text-sm font-black text-slate-900 dark:text-slate-50">Yeni Talepler</h3>
                        <p class="mt-0.5 text-xs text-slate-400">Son 7 gün</p>
                    </div>
                    <span class="ax-badge ax-badge-sky">{{ collect($ticketSeries)->sum('value') }}</span>
                </div>
                <div class="flex h-32 items-end justify-between gap-2">
                    @foreach($ticketSeries as $point)
                        <div class="flex flex-1 flex-col items-center justify-end gap-1.5">
                            <span class="text-[10px] font-bold tabular-nums text-slate-400">{{ $point['value'] }}</span>
                            <div class="w-full rounded-t-md bg-gradient-to-t from-sky-500 to-cyan-400 transition-all hover:brightness-110" style="height: {{ max(4, ($point['value'] / $maxTicket) * 100) }}%"></div>
                            <span class="text-[10px] font-medium text-slate-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Latest tickets + sidebar --}}
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="ax-card overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-5 py-3 dark:border-slate-800 dark:bg-slate-900/40">
                    <div>
                        <h2 class="text-sm font-black text-slate-900 dark:text-slate-50">Son Destek Talepleri</h2>
                        <p class="mt-0.5 text-xs text-slate-400">En yeni 5 talep</p>
                    </div>
                    <a href="{{ route('admin.support.index') }}" class="text-xs font-bold text-violet-600 hover:text-violet-500 dark:text-violet-400">Tümü →</a>
                </div>
                @if($latestTickets->isEmpty())
                    <div class="ax-empty">
                        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">Henüz destek talebi yok.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($latestTickets as $ticket)
                            <a href="{{ route('admin.support.index', ['ticket' => $ticket->id]) }}" class="flex items-center gap-3 px-5 py-3 transition hover:bg-violet-50 dark:hover:bg-violet-900/15">
                                <div class="ax-avatar ax-avatar-sm">{{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}</div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-bold text-slate-800 dark:text-slate-100">{{ $ticket->subject }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-400">{{ $ticket->user->name }} • {{ $ticket->replies_count }} yanıt</p>
                                </div>
                                <span class="ax-badge ax-badge-{{ $statusTone[$ticket->status] ?? 'slate' }}">{{ $statusLabels[$ticket->status] ?? $ticket->status }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="space-y-4">
                <div class="ax-card p-5">
                    <p class="text-[11px] font-black uppercase tracking-wider text-slate-400">Kullanıcılar</p>
                    <div class="mt-4 grid grid-cols-3 gap-2">
                        <div class="ax-card-soft p-3 text-center">
                            <p class="text-xl font-black tabular-nums text-slate-900 dark:text-slate-100">{{ $userStats['total'] }}</p>
                            <p class="text-[10px] font-bold text-slate-400">Toplam</p>
                        </div>
                        <div class="ax-card-soft p-3 text-center" style="background: rgba(124,58,237,.08);">
                            <p class="text-xl font-black tabular-nums" style="color: #7c3aed;">{{ $userStats['admins'] }}</p>
                            <p class="text-[10px] font-bold text-violet-400">Admin</p>
                        </div>
                        <div class="ax-card-soft p-3 text-center" style="background: rgba(16,185,129,.08);">
                            <p class="text-xl font-black tabular-nums" style="color: #059669;">{{ $userStats['today'] }}</p>
                            <p class="text-[10px] font-bold text-emerald-400">Bugün</p>
                        </div>
                    </div>
                </div>

                <div class="ax-card p-5">
                    <p class="text-[11px] font-black uppercase tracking-wider text-slate-400">Hızlı Aksiyonlar</p>
                    <div class="mt-4 space-y-2">
                        <a href="{{ route('admin.users.index') }}" class="ax-list-item">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                            </div>
                            <span class="flex-1 text-sm font-bold text-slate-700 dark:text-slate-200">Kullanıcı Yönetimi</span>
                            <svg class="h-4 w-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </a>
                        <a href="{{ route('admin.support.index') }}" class="ax-list-item">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-600 dark:bg-violet-900/30 dark:text-violet-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                            </div>
                            <span class="flex-1 text-sm font-bold text-slate-700 dark:text-slate-200">Destek Kuyruğu</span>
                            <svg class="h-4 w-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </a>
                        <a href="{{ route('admin.templates.index') }}" class="ax-list-item">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
                            </div>
                            <span class="flex-1 text-sm font-bold text-slate-700 dark:text-slate-200">Yanıt Şablonları</span>
                            <svg class="h-4 w-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-admin-shell>
</div>
