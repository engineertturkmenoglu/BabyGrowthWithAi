<div>
<x-admin-shell title="Kullanıcı Yönetimi" subtitle="Kayıtlı tüm kullanıcıları yönet, admin yetkisi ver/al, detayları incele.">

    <div class="space-y-5">
        {{-- Flash --}}
        @if(session('admin_users_success'))
            <div class="ax-flash ax-flash-success" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('admin_users_success') }}</span>
            </div>
        @endif
        @if(session('admin_users_error'))
            <div class="ax-flash ax-flash-error" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                <span>{{ session('admin_users_error') }}</span>
            </div>
        @endif

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-3">
            <div class="ax-stat">
                <p class="ax-stat-label">Toplam</p>
                <p class="ax-stat-value">{{ $totalCount }}</p>
            </div>
            <div class="ax-stat">
                <p class="ax-stat-label">Admin</p>
                <p class="ax-stat-value" style="color: var(--ax-primary);">{{ $adminCount }}</p>
            </div>
            <div class="ax-stat">
                <p class="ax-stat-label">Bugün</p>
                <p class="ax-stat-value" style="color: #059669;">{{ $todayCount }}</p>
            </div>
        </div>

        {{-- Filters --}}
        <div class="ax-card p-4 sm:p-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="İsim veya e-posta ara..." class="ax-input pl-10">
                </div>
                <select wire:model.live="filterRole" class="ax-select sm:w-44">
                    <option value="">Tüm Roller</option>
                    <option value="admin">Sadece Admin</option>
                    <option value="user">Sadece Kullanıcı</option>
                </select>
            </div>
        </div>

        {{-- User cards --}}
        @if($users->isEmpty())
            <div class="ax-card ax-empty">
                <div class="ax-empty-icon">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                </div>
                <p class="text-base font-bold text-slate-700 dark:text-slate-200">Kullanıcı bulunamadı</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Arama veya filtreleri temizlemeyi deneyin.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($users as $u)
                    <button wire:key="u-{{ $u->id }}" wire:click="openUser({{ $u->id }})" type="button" class="ax-list-item flex-col items-stretch !p-0">
                        <div class="flex items-start gap-3 p-4">
                            <div class="ax-avatar ax-avatar-md">
                                {{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <p class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $u->name }}</p>
                                    @if($u->is_admin)
                                        <span class="ax-badge ax-badge-violet">Admin</span>
                                    @endif
                                    @if($u->id === auth()->id())
                                        <span class="ax-badge ax-badge-emerald">Sen</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ $u->email }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 divide-x divide-slate-100 border-t border-slate-100 bg-slate-50/60 px-1 py-2 text-center dark:divide-slate-800 dark:border-slate-800 dark:bg-slate-900/40">
                            <div>
                                <p class="text-xs font-bold tabular-nums text-slate-700 dark:text-slate-200">{{ $u->babies_count }}</p>
                                <p class="text-[10px] font-medium text-slate-400">Bebek</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold tabular-nums text-slate-700 dark:text-slate-200">{{ $u->support_tickets_count }}</p>
                                <p class="text-[10px] font-medium text-slate-400">Talep</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold tabular-nums text-slate-700 dark:text-slate-200">{{ $u->created_at->format('d M') }}</p>
                                <p class="text-[10px] font-medium text-slate-400">Üye</p>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="ax-card px-4 py-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-admin-shell>

{{-- User Detail Modal --}}
<x-admin-modal wire="showDetailModal" maxWidth="lg">
    @if($activeUser)
        <div class="flex items-start gap-4">
            <div class="ax-avatar ax-avatar-xl">
                {{ mb_strtoupper(mb_substr($activeUser->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="truncate text-xl font-black text-slate-900 dark:text-slate-50">{{ $activeUser->name }}</h3>
                    @if($activeUser->is_admin)
                        <span class="ax-badge ax-badge-violet">Admin</span>
                    @endif
                </div>
                <p class="mt-0.5 truncate text-sm text-slate-500 dark:text-slate-400">{{ $activeUser->email }}</p>
                <p class="mt-2 text-xs text-slate-400 dark:text-slate-500">
                    Üye: {{ $activeUser->created_at->format('d M Y') }}
                    @if($activeUser->email_verified_at) • Doğrulandı @else • <span class="text-amber-600 dark:text-amber-400">E-posta doğrulanmadı</span> @endif
                </p>
            </div>
        </div>

        {{-- Stats --}}
        <div class="mt-5 grid grid-cols-3 gap-2">
            <div class="ax-card-soft p-3 text-center">
                <p class="text-xl font-black tabular-nums text-slate-900 dark:text-slate-100">{{ $userBabies->count() }}</p>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Bebek</p>
            </div>
            <div class="ax-card-soft p-3 text-center">
                <p class="text-xl font-black tabular-nums text-slate-900 dark:text-slate-100">{{ $userTickets->count() }}</p>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Talep</p>
            </div>
            <div class="ax-card-soft p-3 text-center">
                <p class="text-xs font-bold tabular-nums text-slate-700 dark:text-slate-200">{{ $activeUser->locale ?? '—' }}</p>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Locale</p>
            </div>
        </div>

        {{-- Babies --}}
        <div class="mt-5">
            <h4 class="mb-2 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">Bebekler</h4>
            @if($userBabies->isEmpty())
                <p class="ax-card-soft p-4 text-center text-xs text-slate-400">Henüz bebek profili yok.</p>
            @else
                <div class="space-y-2">
                    @foreach($userBabies as $baby)
                        <div class="ax-card-soft flex items-center gap-3 p-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-pink-400 to-rose-500 text-xs font-black text-white">
                                {{ mb_strtoupper(mb_substr($baby->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-slate-800 dark:text-slate-100">{{ $baby->name }}</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                    {{ $baby->birth_date?->format('d M Y') ?? '—' }}
                                    @if($baby->gender) • {{ $baby->gender === 'female' ? 'Kız' : ($baby->gender === 'male' ? 'Erkek' : $baby->gender) }} @endif
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tickets --}}
        <div class="mt-5">
            <div class="mb-2 flex items-center justify-between">
                <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">Destek Talepleri</h4>
                @if($userTickets->isNotEmpty())
                    <a href="{{ route('admin.support.index', ['q' => $activeUser->email]) }}" class="text-xs font-bold text-violet-600 hover:text-violet-500 dark:text-violet-400">Tümü →</a>
                @endif
            </div>
            @if($userTickets->isEmpty())
                <p class="ax-card-soft p-4 text-center text-xs text-slate-400">Henüz destek talebi yok.</p>
            @else
                <div class="space-y-2">
                    @foreach($userTickets as $t)
                        <a href="{{ route('admin.support.index', ['ticket' => $t->id]) }}" class="ax-card-soft flex items-center gap-3 p-3 transition hover:border-violet-300 dark:hover:border-violet-700">
                            <span class="font-mono text-[11px] font-bold text-slate-400">#{{ $t->id }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $t->subject }}</p>
                                <p class="text-[11px] text-slate-400">{{ $t->created_at->diffForHumans() }} • {{ $t->replies_count }} yanıt</p>
                            </div>
                            <span class="ax-badge ax-badge-{{ $t->status === 'open' ? 'sky' : ($t->status === 'in_progress' ? 'amber' : ($t->status === 'answered' ? 'emerald' : 'slate')) }}">
                                {{ $t->statusLabel() }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">Kapat</button>
        @if($activeUser && $activeUser->id !== auth()->id())
            <button wire:click="askDeleteUser({{ $activeUser?->id }})" type="button" class="ax-btn ax-btn-danger">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
                Sil
            </button>
            <button wire:click="askToggleAdmin({{ $activeUser?->id }})" type="button" class="ax-btn ax-btn-primary">
                {{ $activeUser?->is_admin ? 'Admin Yetkisini Kaldır' : 'Admin Yap' }}
            </button>
        @endif
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Toggle Admin --}}
<x-admin-modal wire="showConfirmAdmin" maxWidth="sm">
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 dark:bg-violet-900/30 dark:text-violet-400">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="mt-4 text-lg font-black text-slate-900 dark:text-slate-50">Yetki Değişikliği</h3>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $pendingActionLabel }}</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmToggleAdmin" type="button" class="ax-btn ax-btn-primary">Onayla</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Delete --}}
<x-admin-modal wire="showConfirmDelete" maxWidth="sm">
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
        </div>
        <h3 class="mt-4 text-lg font-black text-slate-900 dark:text-slate-50">Kullanıcıyı Sil</h3>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $pendingActionLabel }}</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmDeleteUser" type="button" class="ax-btn" style="background: #dc2626; color: #fff;">Evet, Sil</button>
    </x-slot:footer>
</x-admin-modal>
</div>
