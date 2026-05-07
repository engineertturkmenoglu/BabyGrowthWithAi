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
@endphp

@if($view === 'list')
    <x-admin-shell title="Destek Talepleri" subtitle="Kullanıcı sorunlarını öncelik, durum ve konuşma geçmişiyle tek panelden yönet.">
        <div class="space-y-5">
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

            {{-- Stats --}}
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach([
                    ['Toplam', $stats['total'], 'slate'],
                    ['Açık', $stats['open'], 'sky'],
                    ['İşlemde', $stats['in_progress'], 'amber'],
                    ['Yanıtlandı', $stats['answered'], 'emerald'],
                    ['Kapatıldı', $stats['closed'], 'slate'],
                ] as [$lbl, $val, $tone])
                    <div class="ax-stat">
                        <p class="ax-stat-label">{{ $lbl }}</p>
                        <p class="ax-stat-value">{{ $val }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Filters --}}
            <div class="ax-card p-4 sm:p-5">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Kullanıcı, e-posta, konu veya mesaj içinde ara..." class="ax-input pl-10">
                    </div>
                    <div class="grid grid-cols-2 gap-2 lg:flex">
                        <select wire:model.live="filterStatus" class="ax-select lg:w-40">
                            <option value="">Tüm Durumlar</option>
                            <option value="open">Açık</option>
                            <option value="in_progress">İşlemde</option>
                            <option value="answered">Yanıtlandı</option>
                            <option value="closed">Kapatıldı</option>
                        </select>
                        <select wire:model.live="filterPriority" class="ax-select lg:w-40">
                            <option value="">Tüm Öncelikler</option>
                            <option value="low">Düşük</option>
                            <option value="normal">Normal</option>
                            <option value="high">Yüksek</option>
                            <option value="urgent">Acil</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Tickets list --}}
            @if($tickets->isEmpty())
                <div class="ax-card ax-empty">
                    <div class="ax-empty-icon">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                    </div>
                    <p class="text-base font-bold text-slate-700 dark:text-slate-200">Talep bulunamadı</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Arama veya filtreleri temizleyin.</p>
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach($tickets as $ticket)
                        @php
                            $isNew = ! $ticket->last_replied_at && $ticket->status === 'open';
                            $sTone = $statusTone[$ticket->status] ?? 'slate';
                            $pTone = $priorityTone[$ticket->priority] ?? 'slate';
                        @endphp
                        <button wire:key="t-{{ $ticket->id }}" wire:click="openTicket({{ $ticket->id }})" type="button" class="ax-list-item">
                            <div class="ax-avatar ax-avatar-md">{{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="font-mono text-[11px] font-bold text-slate-400">#{{ $ticket->id }}</span>
                                    @if($isNew)<span class="h-2 w-2 rounded-full bg-sky-500 shadow-sm shadow-sky-500/40"></span>@endif
                                    <p class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $ticket->subject }}</p>
                                </div>
                                <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ $ticket->user->name }} • {{ $ticket->user->email }}</p>
                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    <span class="ax-badge ax-badge-{{ $sTone }}">
                                        <span class="ax-badge-dot bg-{{ $sTone }}-500"></span>
                                        {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                                    </span>
                                    <span class="ax-badge ax-badge-{{ $pTone }}">{{ $priorityLabels[$ticket->priority] ?? $ticket->priority }}</span>
                                    <span class="text-[11px] text-slate-400">• {{ $ticket->replies_count }} yanıt • {{ ($ticket->last_replied_at ?? $ticket->created_at)->diffForHumans() }}</span>
                                </div>
                            </div>
                            <svg class="hidden h-5 w-5 text-slate-300 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </button>
                    @endforeach
                </div>

                <div class="ax-card px-4 py-3">{{ $tickets->links() }}</div>
            @endif
        </div>
    </x-admin-shell>

@elseif($view === 'detail' && $activeTicket)
    @php
        $sTone = $statusTone[$activeTicket->status] ?? 'slate';
        $pTone = $priorityTone[$activeTicket->priority] ?? 'slate';
    @endphp

    <div class="ax">
        {{-- Detail header --}}
        <div class="mb-5 flex items-start gap-3">
            <button wire:click="goBack" type="button" class="ax-btn ax-btn-icon ax-btn-secondary">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-bold text-slate-400">#{{ $activeTicket->id }}</span>
                    <span class="ax-badge ax-badge-{{ $sTone }}">
                        <span class="ax-badge-dot bg-{{ $sTone }}-500"></span>
                        {{ $statusLabels[$activeTicket->status] }}
                    </span>
                    <span class="ax-badge ax-badge-{{ $pTone }}">{{ $priorityLabels[$activeTicket->priority] }}</span>
                </div>
                <h2 class="mt-2 text-xl font-black tracking-tight text-slate-900 dark:text-slate-50 sm:text-2xl">{{ $activeTicket->subject }}</h2>
                <p class="mt-1 truncate text-sm text-slate-500 dark:text-slate-400">{{ $activeTicket->user->name }} • {{ $activeTicket->user->email }}</p>
            </div>
        </div>

        @if(session('admin_support_success'))
            <div class="ax-flash ax-flash-success mb-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('admin_support_success') }}</span>
            </div>
        @endif
        @if(session('admin_support_error'))
            <div class="ax-flash ax-flash-error mb-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                <span>{{ session('admin_support_error') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
            {{-- Conversation --}}
            <div class="space-y-4">
                {{-- Original message --}}
                <div class="ax-card overflow-hidden">
                    <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50 px-5 py-3 dark:border-slate-800 dark:bg-slate-900/40">
                        <div class="ax-avatar ax-avatar-sm" style="background: linear-gradient(135deg, #475569 0%, #1e293b 100%);">
                            {{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold text-slate-800 dark:text-slate-100">{{ $activeTicket->user->name }}</p>
                            <p class="text-[11px] text-slate-400">{{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $activeTicket->message }}</p>
                    </div>
                </div>

                @foreach($replies as $reply)
                    <div class="ax-card overflow-hidden {{ $reply->is_admin ? 'ring-1 ring-violet-200 dark:ring-violet-800/40' : '' }}">
                        <div class="flex items-center gap-3 border-b px-5 py-3 {{ $reply->is_admin ? 'border-violet-100 bg-violet-50 dark:border-violet-900/40 dark:bg-violet-900/15' : 'border-slate-100 bg-slate-50 dark:border-slate-800 dark:bg-slate-900/40' }}">
                            <div class="ax-avatar ax-avatar-sm">{{ $reply->is_admin ? 'A' : mb_strtoupper(mb_substr($reply->user->name, 0, 1)) }}</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <p class="truncate text-sm font-bold {{ $reply->is_admin ? 'text-violet-700 dark:text-violet-300' : 'text-slate-800 dark:text-slate-100' }}">
                                        {{ $reply->is_admin ? 'Destek Ekibi' : $reply->user->name }}
                                    </p>
                                    @if($reply->is_admin)<span class="ax-badge ax-badge-violet">Admin</span>@endif
                                </div>
                                <p class="text-[11px] text-slate-400">{{ $reply->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="p-5">
                            <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $reply->message }}</p>
                        </div>
                    </div>
                @endforeach

                {{-- Reply form / closed notice --}}
                @if($activeTicket->status !== 'closed')
                    <div class="ax-card overflow-hidden">
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 bg-slate-50 px-5 py-3 dark:border-slate-800 dark:bg-slate-900/40">
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-100">Admin Yanıtı</p>
                            @if($templates->isNotEmpty())
                                <div x-data="{ open: false }" class="relative">
                                    <button type="button" @click="open = !open" class="ax-btn ax-btn-sm ax-btn-secondary">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
                                        Hazır Yanıt
                                    </button>
                                    <div x-show="open" x-cloak @click.outside="open = false" x-transition class="absolute right-0 top-full z-30 mt-2 w-72 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-800">
                                        <div class="max-h-72 overflow-y-auto p-1.5 ax-scroll">
                                            @foreach($templates as $template)
                                                <button type="button" @click="$wire.applyTemplate({{ $template->id }}); open = false" class="block w-full rounded-xl px-3 py-2 text-left transition hover:bg-violet-50 dark:hover:bg-violet-900/30">
                                                    <p class="truncate text-xs font-bold text-slate-700 dark:text-slate-200">{{ $template->title }}</p>
                                                    <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ \Illuminate\Support\Str::limit($template->body, 70) }}</p>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            <textarea wire:model="replyMessage" rows="5" placeholder="Kullanıcıya net, çözüm odaklı bir yanıt yazın..." class="ax-textarea"></textarea>
                            @error('replyMessage')<p class="ax-error">{{ $message }}</p>@enderror
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                                <button wire:click="askClose" type="button" class="ax-btn ax-btn-secondary">Talebi Kapat</button>
                                <button wire:click="sendReply" type="button" class="ax-btn ax-btn-primary">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                                    Yanıtı Gönder
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="ax-card p-5 text-center">
                        <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">Bu talep kapalıdır.</p>
                        <button wire:click="askReopen" type="button" class="ax-btn ax-btn-primary mt-3">Talebi Yeniden Aç</button>
                    </div>
                @endif

                {{-- Internal notes --}}
                <div class="ax-card overflow-hidden">
                    <div class="flex items-center gap-2 border-b border-amber-100 bg-amber-50 px-5 py-3 dark:border-amber-900/40 dark:bg-amber-900/15">
                        <svg class="h-4 w-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <p class="text-sm font-bold text-amber-800 dark:text-amber-200">İç Notlar</p>
                        <span class="ax-badge ax-badge-amber">Sadece Admin</span>
                    </div>
                    <div class="space-y-3 p-5">
                        @forelse($internalNotes as $note)
                            <div class="rounded-xl border border-amber-100 bg-amber-50/50 p-3 dark:border-amber-900/40 dark:bg-amber-900/10">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold text-amber-900 dark:text-amber-200">{{ $note->user->name ?? 'Admin' }} <span class="ml-1 text-[10px] font-medium text-amber-700/70 dark:text-amber-300/70">{{ $note->created_at->diffForHumans() }}</span></p>
                                        <p class="mt-1.5 whitespace-pre-wrap text-xs leading-6 text-slate-700 dark:text-slate-200">{{ $note->body }}</p>
                                    </div>
                                    <button wire:click="askDeleteNote({{ $note->id }})" type="button" class="ax-btn ax-btn-icon ax-btn-ghost shrink-0" title="Sil">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9"/></svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-amber-700/80 dark:text-amber-300/70">Henüz iç not yok. Aşağıdan ilk notu ekleyin.</p>
                        @endforelse

                        <div class="border-t border-amber-100 pt-3 dark:border-amber-900/40">
                            <textarea wire:model="internalNote" rows="2" placeholder="İç not (sadece admin görür)..." class="ax-textarea !min-h-[64px]"></textarea>
                            @error('internalNote')<p class="ax-error">{{ $message }}</p>@enderror
                            <div class="mt-2 flex justify-end">
                                <button wire:click="addInternalNote" type="button" class="ax-btn ax-btn-sm" style="background: #d97706; color: #fff;">Not Ekle</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-4">
                <div class="ax-card p-5">
                    <p class="text-[11px] font-black uppercase tracking-wider text-slate-400">Yönetim</p>
                    <div class="mt-4 space-y-3">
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
                    </div>
                </div>

                <div class="ax-card p-5">
                    <p class="text-[11px] font-black uppercase tracking-wider text-slate-400">Kullanıcı</p>
                    <div class="mt-3 flex items-center gap-3">
                        <div class="ax-avatar ax-avatar-md">{{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}</div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-black text-slate-900 dark:text-slate-100">{{ $activeTicket->user->name }}</p>
                            <p class="truncate text-xs text-slate-400">{{ $activeTicket->user->email }}</p>
                        </div>
                    </div>
                </div>

                <div class="ax-card overflow-hidden">
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-slate-500">Oluşturulma</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $activeTicket->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-slate-500">Son Yanıt</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $activeTicket->last_replied_at ? $activeTicket->last_replied_at->diffForHumans() : '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-slate-500">Yanıt</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $replies->count() }}</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endif

{{-- Confirm: Close --}}
<x-admin-modal wire="showConfirmClose" maxWidth="sm">
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="mt-4 text-lg font-black text-slate-900 dark:text-slate-50">Talebi Kapat</h3>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Bu talebi kapatmak istediğinize emin misiniz? Kapatıldıktan sonra yanıt gönderemezsiniz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmClose" type="button" class="ax-btn" style="background: #475569; color: #fff;">Evet, Kapat</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Reopen --}}
<x-admin-modal wire="showConfirmReopen" maxWidth="sm">
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 dark:bg-violet-900/30 dark:text-violet-400">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
        </div>
        <h3 class="mt-4 text-lg font-black text-slate-900 dark:text-slate-50">Talebi Yeniden Aç</h3>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Talep açık duruma getirilecek ve yanıt göndermeye devam edebileceksiniz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmReopen" type="button" class="ax-btn ax-btn-primary">Yeniden Aç</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Delete Note --}}
<x-admin-modal wire="showConfirmDeleteNote" maxWidth="sm">
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9"/></svg>
        </div>
        <h3 class="mt-4 text-lg font-black text-slate-900 dark:text-slate-50">Notu Sil</h3>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Bu iç notu silmek istediğinize emin misiniz? Geri alınamaz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmDeleteNote" type="button" class="ax-btn" style="background: #dc2626; color: #fff;">Evet, Sil</button>
    </x-slot:footer>
</x-admin-modal>
</div>
