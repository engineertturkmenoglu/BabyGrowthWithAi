<div>
@php
    $statusBadge = [
        'open'        => 'bg-gradient-to-r from-sky-500 to-cyan-500 text-white shadow-md shadow-sky-500/30',
        'in_progress' => 'bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-md shadow-amber-500/30',
        'answered'    => 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-md shadow-emerald-500/30',
        'closed'      => 'bg-gradient-to-r from-slate-500 to-slate-600 text-white shadow-md shadow-slate-500/30',
    ];
@endphp

<x-admin-shell title="{{ __('messages.admin_um_title') }}" subtitle="{{ __('messages.admin_um_subtitle') }}">

    <div class="space-y-6">

        {{-- Flash --}}
        @if(session('admin_users_success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-gradient-to-r from-emerald-50 to-teal-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-sm dark:border-emerald-900/40 dark:from-emerald-500/10 dark:to-teal-500/10 dark:text-emerald-300">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('admin_users_success') }}</span>
            </div>
        @endif
        @if(session('admin_users_error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                 class="flex items-center gap-3 rounded-xl border border-red-200 bg-gradient-to-r from-red-50 to-rose-50 px-4 py-3 text-sm font-semibold text-red-800 shadow-sm dark:border-red-900/40 dark:from-red-500/10 dark:to-rose-500/10 dark:text-red-300">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                <span>{{ session('admin_users_error') }}</span>
            </div>
        @endif

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-3">
            @foreach([
                ['label' => __('messages.admin_um_stat_total'), 'value' => $totalCount, 'grad' => 'from-violet-500 via-purple-500 to-indigo-600', 'glow' => 'shadow-violet-500/40',  'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                ['label' => __('messages.admin_stat_admin'),    'value' => $adminCount,  'grad' => 'from-fuchsia-500 via-purple-500 to-violet-600', 'glow' => 'shadow-fuchsia-500/40', 'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => __('messages.admin_um_stat_today'), 'value' => $todayCount,  'grad' => 'from-emerald-500 via-teal-500 to-green-600',    'glow' => 'shadow-emerald-500/40', 'icon' => 'M12 4.5v15m7.5-7.5h-15'],
            ] as $s)
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $s['grad'] }}"></div>
                    <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-gradient-to-br {{ $s['grad'] }} opacity-10 blur-2xl transition group-hover:opacity-20"></div>
                    <div class="relative">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br {{ $s['grad'] }} text-white shadow-lg {{ $s['glow'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}"/></svg>
                        </div>
                        <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $s['label'] }}</p>
                        <p class="mt-1.5 bg-gradient-to-br {{ $s['grad'] }} bg-clip-text text-3xl font-extrabold tracking-tight text-transparent tabular-nums sm:text-4xl">{{ $s['value'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Filters --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="group relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400 transition group-focus-within:text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="{{ __('messages.admin_um_search_placeholder') }}"
                           class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/30 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-100 dark:focus:bg-slate-800">
                </div>
                <select wire:model.live="filterRole"
                        class="block rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30 sm:w-44 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    <option value="">{{ __('messages.admin_um_filter_all_roles') }}</option>
                    <option value="admin">{{ __('messages.admin_um_filter_admin_only') }}</option>
                    <option value="user">{{ __('messages.admin_um_filter_user_only') }}</option>
                </select>
            </div>
        </div>

        {{-- User cards --}}
        @if($users->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-100 to-indigo-100 text-violet-500 shadow-md shadow-violet-500/20 dark:from-violet-500/15 dark:to-indigo-500/15 dark:text-violet-300">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                </div>
                <p class="mt-4 text-base font-bold text-slate-700 dark:text-slate-200">{{ __('messages.admin_um_not_found') }}</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('messages.admin_um_not_found_hint') }}</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($users as $u)
                    @php
                        $cardGrad = $u->is_admin
                            ? 'from-fuchsia-500 via-purple-500 to-violet-600'
                            : 'from-violet-500 via-indigo-500 to-blue-600';
                        $glowClass = $u->is_admin ? 'shadow-fuchsia-500/40' : 'shadow-violet-500/40';
                    @endphp
                    <button wire:key="u-{{ $u->id }}" wire:click="openUser({{ $u->id }})" type="button"
                            class="group relative flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white text-left shadow-sm transition hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $cardGrad }}"></div>
                        <div class="pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full bg-gradient-to-br {{ $cardGrad }} opacity-10 blur-2xl transition group-hover:opacity-20"></div>

                        <div class="relative flex items-start gap-3 p-5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $cardGrad }} text-base font-bold text-white shadow-md {{ $glowClass }}">
                                {{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <p class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $u->name }}</p>
                                    @if($u->is_admin)
                                        <span class="rounded-full bg-gradient-to-r from-fuchsia-500 to-purple-600 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-md shadow-fuchsia-500/30">Admin</span>
                                    @endif
                                    @if($u->id === auth()->id())
                                        <span class="rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-md shadow-emerald-500/30">{{ __('messages.admin_um_badge_you') }}</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ $u->email }}</p>
                            </div>
                            <svg class="hidden h-4 w-4 text-slate-300 transition-all group-hover:translate-x-0.5 group-hover:text-violet-500 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </div>
                        <div class="relative grid grid-cols-3 divide-x divide-slate-100 border-t border-slate-100 bg-gradient-to-r from-slate-50/40 via-violet-50/30 to-slate-50/40 px-1 py-3 text-center dark:divide-slate-800 dark:border-slate-800 dark:from-slate-800/30 dark:via-violet-500/5 dark:to-slate-800/30">
                            <div>
                                <p class="text-base font-bold tabular-nums text-slate-900 dark:text-slate-100">{{ $u->babies_count }}</p>
                                <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_um_card_baby') }}</p>
                            </div>
                            <div>
                                <p class="text-base font-bold tabular-nums text-slate-900 dark:text-slate-100">{{ $u->support_tickets_count }}</p>
                                <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_um_card_ticket') }}</p>
                            </div>
                            <div>
                                <p class="text-base font-bold tabular-nums text-slate-900 dark:text-slate-100">{{ $u->created_at->format('d M') }}</p>
                                <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_um_card_member') }}</p>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-admin-shell>

{{-- User Detail Modal --}}
<x-admin-modal state="showDetailModal" maxWidth="lg">
    @if($activeUser)
        <div class="flex items-start gap-4">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 via-purple-500 to-indigo-600 text-2xl font-bold text-white shadow-lg shadow-violet-500/40">
                {{ mb_strtoupper(mb_substr($activeUser->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="truncate text-xl font-bold text-slate-900 dark:text-slate-50">{{ $activeUser->name }}</h3>
                    @if($activeUser->is_admin)
                        <span class="rounded-full bg-gradient-to-r from-fuchsia-500 to-purple-600 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-md shadow-fuchsia-500/30">Admin</span>
                    @endif
                </div>
                <p class="mt-0.5 truncate text-sm text-slate-500 dark:text-slate-400">{{ $activeUser->email }}</p>
                <p class="mt-2 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25"/></svg>
                    {{ __('messages.admin_um_member_since', ['date' => $activeUser->created_at->format('d M Y')]) }}
                    @if($activeUser->email_verified_at)
                        <span class="ml-2 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            {{ __('messages.admin_um_verified') }}
                        </span>
                    @else
                        <span class="ml-2 rounded-full bg-amber-50 px-2 py-0.5 font-bold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">{{ __('messages.admin_um_not_verified') }}</span>
                    @endif
                </p>
            </div>
        </div>

        {{-- Stats --}}
        <div class="mt-6 grid grid-cols-3 gap-3">
            <div class="rounded-xl border border-pink-200 bg-gradient-to-br from-pink-50 to-rose-50 p-4 text-center shadow-sm dark:border-pink-900/40 dark:from-pink-500/10 dark:to-rose-500/10">
                <p class="bg-gradient-to-br from-pink-600 to-rose-600 bg-clip-text text-3xl font-extrabold tabular-nums text-transparent dark:from-pink-300 dark:to-rose-300">{{ $userBabies->count() }}</p>
                <p class="mt-1 text-[10px] font-bold uppercase tracking-wider text-pink-600 dark:text-pink-400">{{ __('messages.admin_um_card_baby') }}</p>
            </div>
            <div class="rounded-xl border border-violet-200 bg-gradient-to-br from-violet-50 to-indigo-50 p-4 text-center shadow-sm dark:border-violet-900/40 dark:from-violet-500/10 dark:to-indigo-500/10">
                <p class="bg-gradient-to-br from-violet-600 to-indigo-600 bg-clip-text text-3xl font-extrabold tabular-nums text-transparent dark:from-violet-300 dark:to-indigo-300">{{ $userTickets->count() }}</p>
                <p class="mt-1 text-[10px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">{{ __('messages.admin_um_card_ticket') }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-4 text-center shadow-sm dark:border-slate-700 dark:from-slate-800/40 dark:to-slate-900">
                <p class="text-2xl font-bold tabular-nums text-slate-700 dark:text-slate-200">{{ $activeUser->locale ?? '—' }}</p>
                <p class="mt-1 text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Locale</p>
            </div>
        </div>

        {{-- Babies --}}
        <div class="mt-6">
            <h4 class="mb-2.5 flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.14em] text-pink-600 dark:text-pink-400">
                <span class="h-1.5 w-1.5 rounded-full bg-gradient-to-br from-pink-500 to-rose-500"></span>
                {{ __('messages.admin_um_babies_section') }}
            </h4>
            @if($userBabies->isEmpty())
                <p class="rounded-xl border border-slate-100 bg-slate-50/60 px-4 py-3 text-center text-xs text-slate-400 dark:border-slate-800 dark:bg-slate-800/40 dark:text-slate-500">{{ __('messages.admin_um_no_babies') }}</p>
            @else
                <div class="space-y-2">
                    @foreach($userBabies as $baby)
                        <div class="flex items-center gap-3 rounded-xl border border-pink-100 bg-pink-50/40 p-3 transition hover:bg-pink-50/70 dark:border-pink-900/30 dark:bg-pink-500/5 dark:hover:bg-pink-500/10">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-pink-400 via-rose-500 to-pink-600 text-sm font-bold text-white shadow-md shadow-pink-500/30">
                                {{ mb_strtoupper(mb_substr($baby->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $baby->name }}</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                    {{ $baby->birth_date?->format('d M Y') ?? '—' }}
                                    @if($baby->gender) &middot; {{ $baby->gender === 'female' ? __('messages.admin_um_gender_girl') : ($baby->gender === 'male' ? __('messages.admin_um_gender_boy') : $baby->gender) }} @endif
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tickets --}}
        <div class="mt-6">
            <div class="mb-2.5 flex items-center justify-between">
                <h4 class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.14em] text-violet-600 dark:text-violet-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-gradient-to-br from-violet-500 to-indigo-500"></span>
                    {{ __('messages.admin_um_tickets_section') }}
                </h4>
                @if($userTickets->isNotEmpty())
                    <a href="{{ route('admin.support.index', ['q' => $activeUser->email]) }}" class="inline-flex items-center gap-1 rounded-lg bg-violet-50 px-2.5 py-1 text-[11px] font-bold text-violet-700 transition hover:bg-violet-100 dark:bg-violet-500/10 dark:text-violet-300 dark:hover:bg-violet-500/20">
                        {{ __('messages.admin_um_view_all') }}
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </a>
                @endif
            </div>
            @if($userTickets->isEmpty())
                <p class="rounded-xl border border-slate-100 bg-slate-50/60 px-4 py-3 text-center text-xs text-slate-400 dark:border-slate-800 dark:bg-slate-800/40 dark:text-slate-500">{{ __('messages.admin_um_no_tickets') }}</p>
            @else
                <div class="space-y-2">
                    @foreach($userTickets as $t)
                        <a href="{{ route('admin.support.index', ['ticket' => $t->id]) }}"
                           class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/60 p-3 transition hover:border-violet-300 hover:bg-violet-50/40 dark:border-slate-800 dark:bg-slate-800/40 dark:hover:border-violet-700 dark:hover:bg-violet-500/5">
                            <span class="font-mono text-[11px] font-bold text-slate-400">#{{ $t->id }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $t->subject }}</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $t->created_at->diffForHumans() }} &middot; {{ $t->replies_count }} {{ __('messages.admin_replies_suffix') }}</p>
                            </div>
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $statusBadge[$t->status] ?? '' }}">
                                {{ $t->statusLabel() }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __('messages.admin_um_btn_close') }}</button>
        @if($activeUser && $activeUser->id !== auth()->id())
            <button wire:click="askDeleteUser({{ $activeUser?->id }})" type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 dark:border-red-900/40 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
                {{ __('messages.admin_um_btn_delete') }}
            </button>
            <button wire:click="askToggleAdmin({{ $activeUser?->id }})" type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 via-purple-600 to-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-violet-500/40 transition hover:shadow-lg hover:shadow-violet-500/50">
                {{ $activeUser?->is_admin ? __('messages.admin_um_btn_revoke_admin') : __('messages.admin_um_btn_make_admin') }}
            </button>
        @endif
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Toggle Admin --}}
<x-admin-modal state="showConfirmAdmin" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 via-purple-500 to-indigo-600 text-white shadow-xl shadow-violet-500/40">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_um_confirm_role_title') }}</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $pendingActionLabel }}</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __('messages.admin_um_btn_cancel') }}</button>
        <button wire:click="confirmToggleAdmin" type="button" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-violet-500/40 transition hover:shadow-lg hover:shadow-violet-500/50">{{ __('messages.admin_um_btn_confirm') }}</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Delete --}}
<x-admin-modal state="showConfirmDelete" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-rose-500 via-red-500 to-red-600 text-white shadow-xl shadow-rose-500/40">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_um_confirm_del_title') }}</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $pendingActionLabel }}</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __('messages.admin_um_btn_cancel') }}</button>
        <button wire:click="confirmDeleteUser" type="button" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 to-red-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-rose-500/40 transition hover:shadow-lg hover:shadow-rose-500/50">{{ __('messages.admin_um_btn_yes_delete') }}</button>
    </x-slot:footer>
</x-admin-modal>
</div>
