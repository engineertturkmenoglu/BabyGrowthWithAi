@once
<style>
    .um {
        --panel: rgba(255, 255, 255, 0.92);
        --panel-soft: rgba(248, 250, 252, 0.88);
        --border: rgba(226, 232, 240, 0.92);
        --muted: #64748b;
        --text: #0f172a;
        --shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        color: var(--text);
    }
    .dark .um {
        --panel: rgba(28, 25, 23, 0.84);
        --panel-soft: rgba(12, 10, 9, 0.38);
        --border: rgba(87, 83, 78, 0.75);
        --muted: #a8a29e;
        --text: #fafaf9;
        --shadow: 0 18px 45px rgba(0, 0, 0, 0.32);
    }
    .um-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 24px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    .um-control {
        border: 1px solid var(--border);
        background: var(--panel);
        color: var(--text);
        border-radius: 16px;
        min-height: 44px;
    }
    .um-control:focus { outline: none; border-color: rgba(124, 58, 237, 0.72); box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.16); }
    .um-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .um-table th { padding: 14px 16px; background: var(--panel-soft); color: var(--muted); font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; text-align: left; }
    .um-table td { padding: 14px 16px; border-top: 1px solid rgba(226, 232, 240, 0.72); vertical-align: middle; }
    .dark .um-table td { border-top-color: rgba(87, 83, 78, 0.58); }
    .um-row:hover { background: rgba(124, 58, 237, 0.05); }
    .dark .um-row:hover { background: rgba(124, 58, 237, 0.13); }
    @media (max-width: 760px) {
        .um-table-wrap { display: none; }
    }
    @media (min-width: 761px) {
        .um-mobile { display: none; }
    }
</style>
@endonce

<div class="um space-y-6 pb-10">
    @if(session('admin_users_success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-200" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
            {{ session('admin_users_success') }}
        </div>
    @endif
    @if(session('admin_users_error'))
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 dark:border-red-800/60 dark:bg-red-950/40 dark:text-red-200" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)">
            {{ session('admin_users_error') }}
        </div>
    @endif

    @if($view === 'list')
        <section class="um-card p-5 sm:p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-violet-500 dark:text-violet-400">Admin</p>
                    <h2 class="mt-0.5 text-2xl font-black text-slate-900 dark:text-white sm:text-3xl">Kullanıcı Yönetimi</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-stone-400">Tüm kayıtlı kullanıcıları görüntüle, ara, admin yetkisi ver/al ve detayları incele.</p>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400 dark:text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="İsim veya e-posta ara..."
                               class="um-control w-full py-2.5 pl-9 pr-4 text-sm sm:w-64">
                    </div>
                    <select wire:model.live="filterRole" class="um-control px-3 py-2.5 text-sm font-semibold">
                        <option value="">Tüm Roller</option>
                        <option value="admin">Sadece Admin</option>
                        <option value="user">Sadece Kullanıcı</option>
                    </select>
                </div>
            </div>
        </section>

        <section class="um-card">
            @if($users->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <p class="text-sm font-bold text-slate-700 dark:text-stone-200">Kullanıcı bulunamadı</p>
                    <p class="mt-1 text-xs text-slate-400 dark:text-stone-500">Arama veya filtreleri temizleyin.</p>
                </div>
            @else
                <div class="um-table-wrap overflow-x-auto">
                    <table class="um-table">
                        <thead>
                            <tr>
                                <th>Kullanıcı</th>
                                <th>E-posta</th>
                                <th>Rol</th>
                                <th>Bebek</th>
                                <th>Talep</th>
                                <th>Kayıt</th>
                                <th class="text-right">Aksiyon</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $u)
                                <tr wire:key="user-{{ $u->id }}" class="um-row">
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-indigo-700 text-xs font-black text-white shadow-md shadow-violet-500/20">
                                                {{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <button wire:click="openUser({{ $u->id }})" class="truncate text-left text-sm font-bold text-slate-800 hover:text-violet-700 dark:text-stone-100 dark:hover:text-violet-300">{{ $u->name }}</button>
                                                @if($u->id === auth()->id())
                                                    <p class="text-[10px] font-bold text-violet-500">Sen</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td><p class="truncate text-xs text-slate-500 dark:text-stone-400">{{ $u->email }}</p></td>
                                    <td>
                                        @if($u->is_admin)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-2.5 py-1 text-[11px] font-black text-violet-700 dark:bg-violet-900/40 dark:text-violet-300">
                                                <span class="h-1.5 w-1.5 rounded-full bg-violet-500"></span>
                                                Admin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-600 dark:bg-stone-700 dark:text-stone-300">
                                                Kullanıcı
                                            </span>
                                        @endif
                                    </td>
                                    <td><p class="text-xs font-bold tabular-nums text-slate-700 dark:text-stone-200">{{ $u->babies_count }}</p></td>
                                    <td><p class="text-xs font-bold tabular-nums text-slate-700 dark:text-stone-200">{{ $u->support_tickets_count }}</p></td>
                                    <td><p class="text-xs text-slate-500 dark:text-stone-400">{{ $u->created_at->format('d M Y') }}</p></td>
                                    <td>
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button x-data
                                                    @click="if (confirm('{{ $u->is_admin ? $u->name.' adlı kullanıcının admin yetkisini kaldırmak istediğinize emin misiniz?' : $u->name.' adlı kullanıcıyı admin yapmak istediğinize emin misiniz?' }}')) $wire.toggleAdmin({{ $u->id }})"
                                                    type="button"
                                                    @if($u->id === auth()->id()) disabled class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-[11px] font-bold text-slate-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-600 cursor-not-allowed"
                                                    @else class="rounded-lg border border-violet-200 bg-violet-50 px-2.5 py-1.5 text-[11px] font-bold text-violet-700 transition hover:bg-violet-100 dark:border-violet-800/60 dark:bg-violet-900/30 dark:text-violet-300 dark:hover:bg-violet-900/50" @endif>
                                                {{ $u->is_admin ? 'Kaldır' : 'Admin Yap' }}
                                            </button>
                                            <button x-data
                                                    @click="if (confirm('{{ $u->name }} hesabını ve tüm verilerini (bebek, talep, kayıt) kalıcı olarak silmek istediğinize emin misiniz?')) $wire.deleteUser({{ $u->id }})"
                                                    type="button"
                                                    @if($u->id === auth()->id()) disabled class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-[11px] text-slate-300 dark:border-stone-700 dark:bg-stone-800 cursor-not-allowed"
                                                    @else class="rounded-lg border border-red-200 bg-red-50 px-2 py-1.5 text-red-600 transition hover:bg-red-100 dark:border-red-800/60 dark:bg-red-900/30 dark:text-red-300" @endif title="Sil">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="um-mobile space-y-3 p-4">
                    @foreach($users as $u)
                        <div wire:key="user-mobile-{{ $u->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-stone-700 dark:bg-stone-800">
                            <div class="flex items-start justify-between gap-3">
                                <button wire:click="openUser({{ $u->id }})" class="flex min-w-0 flex-1 items-start gap-3 text-left">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-indigo-700 text-xs font-black text-white shadow-md shadow-violet-500/20">
                                        {{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-800 dark:text-stone-100">{{ $u->name }}</p>
                                        <p class="truncate text-xs text-slate-500 dark:text-stone-400">{{ $u->email }}</p>
                                        <div class="mt-1 flex items-center gap-2">
                                            @if($u->is_admin)
                                                <span class="rounded-full bg-violet-100 px-2 py-0.5 text-[10px] font-black text-violet-700 dark:bg-violet-900/40 dark:text-violet-300">Admin</span>
                                            @endif
                                            <span class="text-[10px] text-slate-400 dark:text-stone-500">{{ $u->babies_count }} bebek • {{ $u->support_tickets_count }} talep</span>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-slate-200/80 px-4 py-3 dark:border-stone-700/70">
                    {{ $users->links() }}
                </div>
            @endif
        </section>

    @elseif($view === 'detail' && $activeUser)
        <div class="flex items-start gap-3">
            <button wire:click="goBack" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:bg-slate-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-400 dark:hover:bg-stone-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-bold uppercase tracking-wider text-violet-500 dark:text-violet-400">Kullanıcı Detayı</p>
                <h2 class="mt-0.5 text-2xl font-black tracking-tight text-slate-900 dark:text-white">{{ $activeUser->name }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-stone-400">{{ $activeUser->email }} • Üye: {{ $activeUser->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="space-y-5">
                <div class="um-card">
                    <div class="border-b border-slate-200/80 bg-slate-50/80 px-5 py-4 dark:border-stone-700/70 dark:bg-stone-900/35">
                        <h3 class="text-sm font-black text-slate-900 dark:text-white">Bebekler ({{ $userBabies->count() }})</h3>
                    </div>
                    @if($userBabies->isEmpty())
                        <p class="px-5 py-8 text-center text-xs text-slate-400 dark:text-stone-500">Henüz bebek profili eklenmemiş.</p>
                    @else
                        <div class="divide-y divide-slate-100 dark:divide-stone-700/60">
                            @foreach($userBabies as $baby)
                                <div class="flex items-center gap-4 px-5 py-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-pink-400 to-rose-500 text-xs font-black text-white">
                                        {{ mb_strtoupper(mb_substr($baby->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-slate-800 dark:text-stone-100">{{ $baby->name }}</p>
                                        <p class="text-xs text-slate-400 dark:text-stone-500">
                                            {{ $baby->birth_date?->format('d M Y') ?? '—' }}
                                            @if($baby->gender) • {{ $baby->gender === 'female' ? 'Kız' : ($baby->gender === 'male' ? 'Erkek' : $baby->gender) }} @endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="um-card">
                    <div class="border-b border-slate-200/80 bg-slate-50/80 px-5 py-4 dark:border-stone-700/70 dark:bg-stone-900/35 flex items-center justify-between">
                        <h3 class="text-sm font-black text-slate-900 dark:text-white">Destek Talepleri ({{ $userTickets->count() }})</h3>
                        <a href="{{ route('admin.support.index', ['q' => $activeUser->email]) }}" class="text-xs font-black text-violet-600 hover:text-violet-500 dark:text-violet-300">Hepsini Gör</a>
                    </div>
                    @if($userTickets->isEmpty())
                        <p class="px-5 py-8 text-center text-xs text-slate-400 dark:text-stone-500">Henüz destek talebi yok.</p>
                    @else
                        <div class="divide-y divide-slate-100 dark:divide-stone-700/60">
                            @foreach($userTickets as $t)
                                <a href="{{ route('admin.support.index', ['ticket' => $t->id]) }}" class="flex items-center gap-3 px-5 py-3 transition hover:bg-violet-50/70 dark:hover:bg-violet-900/15">
                                    <span class="font-mono text-xs font-bold text-slate-400 dark:text-stone-500">#{{ $t->id }}</span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-slate-700 dark:text-stone-200">{{ $t->subject }}</p>
                                        <p class="text-[11px] text-slate-400 dark:text-stone-500">{{ $t->created_at->diffForHumans() }} • {{ $t->replies_count }} yanıt</p>
                                    </div>
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-600 dark:bg-stone-700 dark:text-stone-300">{{ $t->statusLabel() }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <aside class="space-y-5">
                <div class="um-card p-5">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-stone-500">Yetki</p>
                    <div class="mt-3">
                        @if($activeUser->is_admin)
                            <div class="rounded-2xl bg-violet-50 px-3 py-2 text-center text-sm font-black text-violet-700 dark:bg-violet-900/30 dark:text-violet-300">Admin</div>
                        @else
                            <div class="rounded-2xl bg-slate-50 px-3 py-2 text-center text-sm font-black text-slate-700 dark:bg-stone-900/40 dark:text-stone-200">Standart Kullanıcı</div>
                        @endif

                        @if($activeUser->id !== auth()->id())
                            <button x-data
                                    @click="if (confirm('{{ $activeUser->is_admin ? 'Admin yetkisini kaldır?' : 'Admin yap?' }}')) $wire.toggleAdmin({{ $activeUser->id }})"
                                    type="button"
                                    class="mt-3 w-full rounded-2xl border border-violet-200 bg-violet-50 px-4 py-2.5 text-xs font-black text-violet-700 transition hover:bg-violet-100 dark:border-violet-800/60 dark:bg-violet-900/30 dark:text-violet-300">
                                {{ $activeUser->is_admin ? 'Admin Yetkisini Kaldır' : 'Admin Yap' }}
                            </button>
                        @endif
                    </div>
                </div>

                <div class="um-card p-5">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-stone-500">Hesap Bilgisi</p>
                    <div class="mt-3 space-y-2 text-xs">
                        <div class="flex justify-between"><span class="text-slate-500 dark:text-stone-400">Locale</span><span class="font-bold text-slate-700 dark:text-stone-200">{{ $activeUser->locale ?? '—' }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500 dark:text-stone-400">Saat Dilimi</span><span class="font-bold text-slate-700 dark:text-stone-200">{{ $activeUser->timezone ?? '—' }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500 dark:text-stone-400">Doğrulama</span><span class="font-bold text-slate-700 dark:text-stone-200">{{ $activeUser->email_verified_at ? 'Doğrulandı' : 'Bekliyor' }}</span></div>
                    </div>
                </div>

                @if($activeUser->id !== auth()->id())
                    <div class="rounded-2xl border border-red-200 bg-red-50/50 p-5 dark:border-red-800/40 dark:bg-red-950/20">
                        <p class="text-xs font-black uppercase tracking-wider text-red-700 dark:text-red-300">Tehlikeli Bölge</p>
                        <p class="mt-1.5 text-[11px] text-red-600 dark:text-red-400">Bu kullanıcının ve ilişkili tüm verilerinin (bebek, talep, kayıt) kalıcı silinmesi.</p>
                        <button x-data
                                @click="if (confirm('Kalıcı sil? Bu işlem geri alınamaz.')) $wire.deleteUser({{ $activeUser->id }})"
                                type="button"
                                class="mt-3 w-full rounded-xl border border-red-300 bg-white px-4 py-2.5 text-xs font-black text-red-600 transition hover:bg-red-100 dark:border-red-800/60 dark:bg-stone-900/40 dark:text-red-300 dark:hover:bg-red-900/20">
                            Kullanıcıyı Sil
                        </button>
                    </div>
                @endif
            </aside>
        </div>
    @endif
</div>
