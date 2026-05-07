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
    $statusTone = ['open' => 'sky', 'in_progress' => 'amber', 'answered' => 'emerald', 'closed' => 'slate'];
    $priorityTone = ['low' => 'slate', 'normal' => 'blue', 'high' => 'amber', 'urgent' => 'red'];

    $statItems = [
        ['label' => 'Toplam',     'value' => $stats['total'],       'color' => '#7c3aed', 'bg' => 'rgba(124,58,237,.10)',  'icon' => 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
        ['label' => 'Açık',       'value' => $stats['open'],        'color' => '#0284c7', 'bg' => 'rgba(2,132,199,.10)',   'icon' => 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z'],
        ['label' => 'İşlemde',    'value' => $stats['in_progress'], 'color' => '#b45309', 'bg' => 'rgba(180,83,9,.10)',    'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Yanıtlandı', 'value' => $stats['answered'],    'color' => '#047857', 'bg' => 'rgba(4,120,87,.10)',    'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Kapatıldı',  'value' => $stats['closed'],      'color' => '#475569', 'bg' => 'rgba(71,85,105,.10)',   'icon' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
@endphp

{{-- ======================== LIST VIEW ======================== --}}
@if($view === 'list')
    <x-admin-shell title="Destek Talepleri" subtitle="Kullanıcı sorunlarını öncelik, durum ve konuşma geçmişiyle tek panelden yönet.">
        <div class="space-y-6">

            {{-- Flash messages --}}
            @if(session('admin_support_success'))
                <div class="ax-flash ax-flash-success" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('admin_support_success') }}</span>
                </div>
            @endif
            @if(session('admin_support_error'))
                <div class="ax-flash ax-flash-error" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                    <span>{{ session('admin_support_error') }}</span>
                </div>
            @endif

            {{-- Stats grid --}}
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach($statItems as $item)
                    <div class="ax-card flex flex-col gap-3 p-4" style="border-top: 3px solid {{ $item['color'] }};">
                        <div class="flex items-center justify-between">
                            <p class="text-[11px] font-bold uppercase tracking-widest" style="color: var(--ax-subtle);">{{ $item['label'] }}</p>
                            <div class="flex h-8 w-8 items-center justify-center rounded-xl" style="background: {{ $item['bg'] }};">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="color: {{ $item['color'] }};"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                            </div>
                        </div>
                        <p class="text-2xl font-black tabular-nums sm:text-3xl" style="color: var(--ax-text);">{{ $item['value'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Filters --}}
            <div class="ax-card p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Kullanıcı, e-posta, konu veya mesaj içinde ara…" class="ax-input pl-10">
                    </div>
                    <div class="flex gap-2">
                        <select wire:model.live="filterStatus" class="ax-select sm:w-40">
                            <option value="">Tüm Durumlar</option>
                            <option value="open">Açık</option>
                            <option value="in_progress">İşlemde</option>
                            <option value="answered">Yanıtlandı</option>
                            <option value="closed">Kapatıldı</option>
                        </select>
                        <select wire:model.live="filterPriority" class="ax-select sm:w-40">
                            <option value="">Tüm Öncelikler</option>
                            <option value="low">Düşük</option>
                            <option value="normal">Normal</option>
                            <option value="high">Yüksek</option>
                            <option value="urgent">Acil</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Ticket list --}}
            @if($tickets->isEmpty())
                <div class="ax-card ax-empty">
                    <div class="ax-empty-icon">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                    </div>
                    <p class="text-base font-bold text-slate-700 dark:text-slate-200">Talep bulunamadı</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Arama veya filtreleri temizleyin.</p>
                </div>
            @else
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900" style="box-shadow: var(--ax-shadow-md);">
                    @foreach($tickets as $i => $ticket)
                        @php
                            $isNew  = ! $ticket->last_replied_at && $ticket->status === 'open';
                            $sTone  = $statusTone[$ticket->status] ?? 'slate';
                            $pTone  = $priorityTone[$ticket->priority] ?? 'slate';
                            $accentColors = ['open'=>'#0284c7','in_progress'=>'#d97706','answered'=>'#059669','closed'=>'#64748b'];
                            $accentColor = $accentColors[$ticket->status] ?? '#64748b';
                        @endphp
                        <button wire:key="t-{{ $ticket->id }}" wire:click="openTicket({{ $ticket->id }})"
                                type="button"
                                class="group flex w-full items-start gap-4 px-5 py-4 text-left transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/60 {{ $i > 0 ? 'border-t border-slate-100 dark:border-slate-800' : '' }}"
                                style="border-left: 4px solid {{ $accentColor }};">
                            <div class="ax-avatar ax-avatar-md shrink-0 mt-0.5">{{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-[11px] font-bold text-slate-400">#{{ $ticket->id }}</span>
                                    @if($isNew)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-sky-700 dark:bg-sky-900/30 dark:text-sky-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>Yeni
                                        </span>
                                    @endif
                                    <span class="ax-badge ax-badge-{{ $sTone }}">
                                        <span class="ax-badge-dot" style="background: {{ $accentColor }};"></span>
                                        {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                                    </span>
                                    <span class="ax-badge ax-badge-{{ $pTone }}">{{ $priorityLabels[$ticket->priority] ?? $ticket->priority }}</span>
                                </div>
                                <p class="mt-1.5 text-sm font-bold text-slate-900 dark:text-slate-100">{{ $ticket->subject }}</p>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $ticket->user->name }} &bull; {{ $ticket->user->email }}</p>
                                <p class="mt-1.5 text-[11px] text-slate-400">{{ $ticket->replies_count }} yanıt &bull; {{ ($ticket->last_replied_at ?? $ticket->created_at)->diffForHumans() }}</p>
                            </div>
                            <svg class="mt-1 hidden h-4 w-4 shrink-0 text-slate-300 transition-transform group-hover:translate-x-0.5 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </button>
                    @endforeach
                </div>

                @if($tickets->hasPages())
                    <div class="ax-card px-5 py-3">{{ $tickets->links() }}</div>
                @endif
            @endif

        </div>
    </x-admin-shell>

{{-- ======================== DETAIL VIEW ======================== --}}
@elseif($view === 'detail' && $activeTicket)
    @php
        $sTone = $statusTone[$activeTicket->status] ?? 'slate';
        $pTone = $priorityTone[$activeTicket->priority] ?? 'slate';
        $accentColors = ['open'=>'#0284c7','in_progress'=>'#d97706','answered'=>'#059669','closed'=>'#64748b'];
        $headerAccent = $accentColors[$activeTicket->status] ?? '#64748b';
    @endphp

    <div class="ax space-y-5">

        {{-- Detail hero header --}}
        <div class="ax-card overflow-hidden" style="border-top: 4px solid {{ $headerAccent }};">
            <div class="flex items-start gap-4 p-5 sm:p-6">
                <button wire:click="goBack" type="button" class="ax-btn ax-btn-icon ax-btn-secondary shrink-0 mt-0.5">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                </button>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-bold text-slate-400">#{{ $activeTicket->id }}</span>
                        <span class="ax-badge ax-badge-{{ $sTone }}">
                            <span class="ax-badge-dot" style="background: {{ $headerAccent }};"></span>
                            {{ $statusLabels[$activeTicket->status] }}
                        </span>
                        <span class="ax-badge ax-badge-{{ $pTone }}">{{ $priorityLabels[$activeTicket->priority] }}</span>
                    </div>
                    <h2 class="mt-2 text-xl font-black tracking-tight text-slate-900 dark:text-slate-50 sm:text-2xl">{{ $activeTicket->subject }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $activeTicket->user->name }} &bull; {{ $activeTicket->user->email }} &bull; {{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('admin_support_success'))
            <div class="ax-flash ax-flash-success" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('admin_support_success') }}</span>
            </div>
        @endif
        @if(session('admin_support_error'))
            <div class="ax-flash ax-flash-error" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                <span>{{ session('admin_support_error') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_300px]">

            {{-- ---- Left: Conversation + Reply ---- --}}
            <div class="space-y-4">

                {{-- Original message --}}
                <div class="ax-card overflow-hidden">
                    <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-900/50">
                        <div class="ax-avatar ax-avatar-sm" style="background: linear-gradient(135deg, #475569 0%, #1e293b 100%);">
                            {{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $activeTicket->user->name }}</p>
                            <p class="text-[11px] text-slate-400">{{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500 dark:bg-slate-800 dark:text-slate-400">İlk Mesaj</span>
                    </div>
                    <div class="p-5 sm:p-6">
                        <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $activeTicket->message }}</p>
                    </div>
                </div>

                {{-- Replies thread --}}
                @foreach($replies as $reply)
                    @if($reply->is_admin)
                        {{-- Admin reply --}}
                        <div class="ax-card overflow-hidden" style="border-left: 3px solid #7c3aed;">
                            <div class="flex items-center gap-3 border-b border-violet-100 bg-violet-50 px-5 py-3.5 dark:border-violet-900/30 dark:bg-violet-900/10">
                                <div class="ax-avatar ax-avatar-sm">A</div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-bold text-violet-700 dark:text-violet-300">Destek Ekibi</p>
                                        <span class="ax-badge ax-badge-violet">Admin</span>
                                    </div>
                                    <p class="text-[11px] text-slate-400">{{ $reply->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="p-5 sm:p-6">
                                <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $reply->message }}</p>
                            </div>
                        </div>
                    @else
                        {{-- User reply --}}
                        <div class="ax-card overflow-hidden">
                            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-900/50">
                                <div class="ax-avatar ax-avatar-sm" style="background: linear-gradient(135deg, #475569 0%, #1e293b 100%);">
                                    {{ mb_strtoupper(mb_substr($reply->user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $reply->user->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $reply->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="p-5 sm:p-6">
                                <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $reply->message }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach

                {{-- Reply form or closed notice --}}
                @if($activeTicket->status !== 'closed')
                    <div class="ax-card overflow-hidden" style="border-left: 3px solid #7c3aed;">
                        <div class="flex items-center justify-between gap-3 border-b border-violet-100 bg-violet-50 px-5 py-3.5 dark:border-violet-900/30 dark:bg-violet-900/10">
                            <div class="flex items-center gap-2">
                                <div class="ax-avatar ax-avatar-sm">A</div>
                                <p class="text-sm font-bold text-violet-700 dark:text-violet-300">Admin Yanıtı Yaz</p>
                            </div>
                            @if($templates->isNotEmpty())
                                <div x-data="{ open: false }" class="relative">
                                    <button type="button" @click="open = !open" class="ax-btn ax-btn-sm ax-btn-secondary">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
                                        Hazır Yanıt
                                    </button>
                                    <div x-show="open" x-cloak @click.outside="open = false" x-transition class="absolute right-0 top-full z-30 mt-2 w-72 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-800">
                                        <div class="max-h-72 overflow-y-auto p-1.5 ax-scroll">
                                            @foreach($templates as $template)
                                                <button type="button" @click="$wire.applyTemplate({{ $template->id }}); open = false" class="block w-full rounded-xl px-3 py-2.5 text-left transition hover:bg-violet-50 dark:hover:bg-violet-900/30">
                                                    <p class="truncate text-xs font-bold text-slate-700 dark:text-slate-200">{{ $template->title }}</p>
                                                    <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ \Illuminate\Support\Str::limit($template->body, 70) }}</p>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="p-5 sm:p-6">
                            <textarea wire:model="replyMessage" rows="5" placeholder="Kullanıcıya net, çözüm odaklı bir yanıt yazın…" class="ax-textarea"></textarea>
                            @error('replyMessage')<p class="ax-error mt-1.5">{{ $message }}</p>@enderror
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                <button wire:click="askClose" type="button" class="ax-btn ax-btn-secondary">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Talebi Kapat
                                </button>
                                <button wire:click="sendReply" type="button" class="ax-btn ax-btn-primary">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                                    Yanıtı Gönder
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="ax-card p-6 text-center">
                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 dark:bg-slate-800">
                            <svg class="h-6 w-6 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                        </div>
                        <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Bu talep kapatılmıştır.</p>
                        <p class="mt-1 text-xs text-slate-400">Yanıt göndermek için talebi yeniden açın.</p>
                        <button wire:click="askReopen" type="button" class="ax-btn ax-btn-primary mt-4">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
                            Talebi Yeniden Aç
                        </button>
                    </div>
                @endif

                {{-- Internal notes --}}
                <div class="overflow-hidden rounded-2xl border border-amber-200 dark:border-amber-900/40" style="box-shadow: var(--ax-shadow-md);">
                    <div class="flex items-center gap-3 border-b border-amber-200 bg-amber-50 px-5 py-3.5 dark:border-amber-900/40 dark:bg-amber-900/10">
                        <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 dark:bg-amber-900/30">
                            <svg class="h-4 w-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
                        </div>
                        <p class="text-sm font-bold text-amber-800 dark:text-amber-200">İç Notlar</p>
                        <span class="ax-badge ax-badge-amber ml-auto">Sadece Admin</span>
                    </div>

                    <div class="bg-amber-50/30 p-5 dark:bg-amber-900/5">
                        @forelse($internalNotes as $note)
                            <div class="mb-3 rounded-xl border border-amber-100 bg-white p-4 shadow-sm dark:border-amber-900/30 dark:bg-slate-900/60">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-xs font-bold text-amber-900 dark:text-amber-200">{{ $note->user->name ?? 'Admin' }}</p>
                                            <span class="text-[10px] text-amber-600/70 dark:text-amber-400/70">{{ $note->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="mt-2 whitespace-pre-wrap text-xs leading-6 text-slate-700 dark:text-slate-200">{{ $note->body }}</p>
                                    </div>
                                    <button wire:click="askDeleteNote({{ $note->id }})" type="button" class="ax-btn ax-btn-icon ax-btn-ghost shrink-0 text-red-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20" title="Sil">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="mb-4 text-xs text-amber-700/70 dark:text-amber-400/70">Henüz iç not yok. Aşağıdan ilk notu ekleyin.</p>
                        @endforelse

                        <div class="border-t border-amber-200 pt-4 dark:border-amber-900/30">
                            <textarea wire:model="internalNote" rows="2" placeholder="İç not ekle (sadece adminler görür)…" class="ax-textarea !min-h-[72px] !border-amber-200 dark:!border-amber-900/40"></textarea>
                            @error('internalNote')<p class="ax-error mt-1.5">{{ $message }}</p>@enderror
                            <div class="mt-3 flex justify-end">
                                <button wire:click="addInternalNote" type="button" class="ax-btn ax-btn-sm" style="background: linear-gradient(135deg, #d97706, #b45309); color: #fff; box-shadow: 0 3px 10px rgba(180,83,9,.30);">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    Not Ekle
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>{{-- /left --}}

            {{-- ---- Right: Sidebar ---- --}}
            <aside class="space-y-4 xl:sticky xl:top-6 xl:self-start">

                {{-- Management actions --}}
                <div class="ax-card p-5">
                    <p class="mb-4 text-[11px] font-black uppercase tracking-widest text-slate-400">Yönetim</p>
                    <div class="space-y-4">
                        <div>
                            <label class="ax-label">Durum</label>
                            <select wire:model.live="newStatus" wire:change="updateStatus" class="ax-select">
                                <option value="open">Açık</option>
                                <option value="in_progress">İşlemde</option>
                                <option value="answered">Yanıtlandı</option>
                                <option value="closed">Kapatıldı</option>
                            </select>
                        </div>
                        <div>
                            <label class="ax-label">Öncelik</label>
                            <select wire:model.live="newPriority" wire:change="updatePriority" class="ax-select">
                                <option value="low">Düşük</option>
                                <option value="normal">Normal</option>
                                <option value="high">Yüksek</option>
                                <option value="urgent">Acil</option>
                            </select>
                        </div>
                        @if($activeTicket->status !== 'closed')
                            <button wire:click="askClose" type="button" class="ax-btn ax-btn-secondary w-full">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Talebi Kapat
                            </button>
                        @else
                            <button wire:click="askReopen" type="button" class="ax-btn ax-btn-primary w-full">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
                                Yeniden Aç
                            </button>
                        @endif
                    </div>
                </div>

                {{-- User info --}}
                <div class="ax-card p-5">
                    <p class="mb-4 text-[11px] font-black uppercase tracking-widest text-slate-400">Kullanıcı</p>
                    <div class="flex items-center gap-3">
                        <div class="ax-avatar ax-avatar-md shrink-0">{{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}</div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-black text-slate-900 dark:text-slate-100">{{ $activeTicket->user->name }}</p>
                            <p class="truncate text-xs text-slate-400">{{ $activeTicket->user->email }}</p>
                        </div>
                    </div>
                </div>

                {{-- Timeline --}}
                <div class="ax-card overflow-hidden">
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        <div class="flex items-center justify-between px-5 py-3.5">
                            <span class="text-xs text-slate-500">Oluşturulma</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $activeTicket->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3.5">
                            <span class="text-xs text-slate-500">Son Yanıt</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $activeTicket->last_replied_at ? $activeTicket->last_replied_at->diffForHumans() : '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3.5">
                            <span class="text-xs text-slate-500">Yanıt Sayısı</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $replies->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3.5">
                            <span class="text-xs text-slate-500">İç Not</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $internalNotes->count() }}</span>
                        </div>
                    </div>
                </div>

            </aside>{{-- /sidebar --}}

        </div>{{-- /grid --}}
    </div>{{-- /.ax --}}
@endif

{{-- ======================== MODALS ======================== --}}

{{-- Confirm: Close --}}
<x-admin-modal wire="showConfirmClose" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 dark:bg-slate-800">
            <svg class="h-8 w-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-lg font-black text-slate-900 dark:text-slate-50">Talebi Kapat</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Bu talebi kapatmak istediğinize emin misiniz? Kapatıldıktan sonra yanıt gönderemezsiniz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmClose" type="button" class="ax-btn" style="background: #475569; color: #fff;">Evet, Kapat</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Reopen --}}
<x-admin-modal wire="showConfirmReopen" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-100 dark:bg-violet-900/30">
            <svg class="h-8 w-8 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
        </div>
        <h3 class="text-lg font-black text-slate-900 dark:text-slate-50">Talebi Yeniden Aç</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Talep açık duruma getirilecek ve yanıt göndermeye devam edebileceksiniz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmReopen" type="button" class="ax-btn ax-btn-primary">Yeniden Aç</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Delete Note --}}
<x-admin-modal wire="showConfirmDeleteNote" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-100 dark:bg-red-900/30">
            <svg class="h-8 w-8 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
        </div>
        <h3 class="text-lg font-black text-slate-900 dark:text-slate-50">Notu Sil</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Bu iç notu silmek istediğinize emin misiniz? Bu işlem geri alınamaz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmDeleteNote" type="button" class="ax-btn ax-btn-danger">Evet, Sil</button>
    </x-slot:footer>
</x-admin-modal>

</div>
