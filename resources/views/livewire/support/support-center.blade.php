<div>
@php
    $statusLabels = ['open' => 'Açık', 'in_progress' => 'İşlemde', 'answered' => 'Yanıtlandı', 'closed' => 'Kapatıldı'];
    $statusTone = ['open' => 'sky', 'in_progress' => 'amber', 'answered' => 'emerald', 'closed' => 'slate'];
    $priorityLabels = ['low' => 'Düşük', 'normal' => 'Normal', 'high' => 'Yüksek', 'urgent' => 'Acil'];
    $priorityTone = ['low' => 'slate', 'normal' => 'blue', 'high' => 'amber', 'urgent' => 'red'];
@endphp

<div class="ax mx-auto max-w-3xl space-y-5 pb-10">
    {{-- Flash --}}
    @if(session('support_success'))
        <div class="ax-flash ax-flash-success" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('support_success') }}</span>
        </div>
    @endif
    @if(session('support_error'))
        <div class="ax-flash ax-flash-error" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            <span>{{ session('support_error') }}</span>
        </div>
    @endif

    @if($view === 'list')
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400">Destek Merkezi</p>
                <h2 class="mt-0.5 text-2xl font-black tracking-tight text-slate-900 dark:text-white">Destek Taleplerim</h2>
            </div>
            <button wire:click="$set('view','create')" type="button" class="ax-btn ax-btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Yeni Talep
            </button>
        </div>

        @if($tickets->isEmpty())
            <div class="ax-card ax-empty">
                <div class="ax-empty-icon">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                </div>
                <p class="text-base font-bold text-slate-700 dark:text-slate-200">Henüz talep yok</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Bir sorunuz mu var? Hemen talep oluşturabilirsiniz.</p>
                <button wire:click="$set('view','create')" type="button" class="ax-btn ax-btn-primary mt-5">
                    Yeni Talep Oluştur
                </button>
            </div>
        @else
            <div class="space-y-2.5">
                @foreach($tickets as $ticket)
                    @php
                        $sTone = $statusTone[$ticket->status] ?? 'slate';
                        $pTone = $priorityTone[$ticket->priority] ?? 'slate';
                        $hasNewReply = $ticket->status === 'answered' && $ticket->last_replied_at;
                    @endphp
                    <button wire:click="openTicket({{ $ticket->id }})" wire:key="t-{{ $ticket->id }}" type="button" class="ax-list-item">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <p class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $ticket->subject }}</p>
                                <span class="ax-badge ax-badge-{{ $sTone }}">
                                    <span class="ax-badge-dot ax-dot-{{ $sTone }}" aria-hidden="true"></span>
                                    {{ $statusLabels[$ticket->status] }}
                                </span>
                                @if($ticket->priority !== 'normal')
                                    <span class="ax-badge ax-badge-{{ $pTone }}">{{ $priorityLabels[$ticket->priority] }}</span>
                                @endif
                                @if($hasNewReply)
                                    <span class="ax-badge ax-badge-emerald">Yeni yanıt</span>
                                @endif
                            </div>
                            <p class="mt-1 line-clamp-1 text-xs font-medium text-slate-600 dark:text-slate-300">{{ $ticket->message }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">
                                {{ $ticket->created_at->diffForHumans() }}
                                @if(($ticket->replies_count ?? 0) > 0) • {{ $ticket->replies_count }} yanıt @endif
                            </p>
                        </div>
                        <svg class="hidden h-4 w-4 text-slate-500 sm:block dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                @endforeach
            </div>
        @endif

    @elseif($view === 'create')
        <div class="flex items-center gap-3">
            <button wire:click="goBack" type="button" class="ax-btn ax-btn-icon ax-btn-secondary">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400">Destek Merkezi</p>
                <h2 class="mt-0.5 text-xl font-black text-slate-900 dark:text-white">Yeni Destek Talebi</h2>
            </div>
        </div>

        <div class="ax-card overflow-hidden">
            <div class="ax-support-section-head px-5 py-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">Talep Formu</p>
                <p class="mt-0.5 text-xs font-medium text-slate-700 dark:text-slate-400">Konu ve mesajınız ekibimize iletilir; yanıtları bu sayfadan takip edersiniz.</p>
            </div>
            <div class="space-y-5 p-5 md:p-6">
                <div>
                    <label class="ax-label">Konu <span class="text-red-500">*</span></label>
                    <input wire:model="subject" type="text" placeholder="Talebinizin konusunu kısaca yazın…" class="ax-input">
                    @error('subject')<p class="ax-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="ax-label">Öncelik</label>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach(['low' => 'Düşük', 'normal' => 'Normal', 'high' => 'Yüksek', 'urgent' => 'Acil'] as $val => $label)
                            <button type="button" wire:click="$set('priority','{{ $val }}')"
                                    class="rounded-xl border-2 px-3 py-2.5 text-xs font-bold transition
                                        {{ $priority === $val
                                            ? 'border-violet-500 bg-violet-50 text-violet-900 ring-2 ring-violet-300 dark:border-violet-400 dark:bg-violet-950/40 dark:text-violet-200 dark:ring-violet-800/50'
                                            : 'border-slate-300 bg-slate-50 text-slate-800 hover:border-slate-400 hover:bg-white dark:border-slate-600 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="ax-label">Mesajınız <span class="text-red-500">*</span></label>
                    <textarea wire:model="message" rows="6" placeholder="Sorununuzu veya talebinizi detaylı şekilde açıklayın…" class="ax-textarea"></textarea>
                    @error('message')<p class="ax-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center justify-end gap-2 border-t-2 border-slate-200 pt-5 dark:border-slate-700">
                    <button wire:click="goBack" type="button" class="ax-btn ax-btn-secondary">İptal</button>
                    <button wire:click="createTicket" type="button" class="ax-btn ax-btn-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                        Talebi Gönder
                    </button>
                </div>
            </div>
        </div>

    @elseif($view === 'detail' && $activeTicket)
        @php $sTone = $statusTone[$activeTicket->status] ?? 'slate'; @endphp

        <div class="flex items-start gap-3">
            <button wire:click="goBack" type="button" class="ax-btn ax-btn-icon ax-btn-secondary">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-[11px] font-bold text-slate-400">#{{ $activeTicket->id }}</span>
                    <span class="ax-badge ax-badge-{{ $sTone }}">
                        <span class="ax-badge-dot ax-dot-{{ $sTone }}" aria-hidden="true"></span>
                        {{ $statusLabels[$activeTicket->status] }}
                    </span>
                </div>
                <h2 class="mt-1 text-xl font-black text-slate-900 dark:text-white">{{ $activeTicket->subject }}</h2>
            </div>
        </div>

        {{-- Original message --}}
        <div class="ax-card overflow-hidden">
            <div class="ax-support-section-head flex items-center gap-3 px-5 py-3.5">
                <div class="ax-avatar ax-avatar-sm">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-400">{{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
            <div class="p-5">
                <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $activeTicket->message }}</p>
            </div>
        </div>

        {{-- Replies --}}
        @foreach($replies as $reply)
            @php $isAdmin = $reply->is_admin; @endphp
            <div class="ax-card overflow-hidden {{ $isAdmin ? 'ring-2 ring-violet-300 dark:ring-violet-700/50' : '' }}">
                <div class="flex items-center gap-3 border-b-2 px-5 py-3.5 {{ $isAdmin ? 'border-violet-200 bg-violet-100/80 dark:border-violet-800 dark:bg-violet-950/35' : 'border-slate-200 ax-support-section-head dark:border-slate-600' }}">
                    <div class="ax-avatar ax-avatar-sm">{{ $isAdmin ? 'A' : mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-sm font-bold {{ $isAdmin ? 'text-violet-700 dark:text-violet-300' : 'text-slate-800 dark:text-slate-100' }}">
                                {{ $isAdmin ? 'Destek Ekibi' : auth()->user()->name }}
                            </p>
                            @if($isAdmin)<span class="ax-badge ax-badge-violet">Resmi Yanıt</span>@endif
                        </div>
                        <p class="text-[11px] text-slate-400">{{ $reply->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="p-5">
                    <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $reply->message }}</p>
                </div>
            </div>
        @endforeach

        @if($activeTicket->status !== 'closed')
            <div class="ax-support-reply-box">
                <div class="border-b-2 border-slate-200 bg-gradient-to-r from-violet-50 to-slate-50 px-5 py-3.5 dark:border-slate-600 dark:from-violet-950/30 dark:to-slate-900/50">
                    <p class="text-sm font-bold text-slate-900 dark:text-slate-100">Yanıtınızı yazın</p>
                    <p class="mt-0.5 text-xs font-medium text-slate-600 dark:text-slate-400">Mesajınız destek ekibine gider.</p>
                </div>
                <div class="space-y-3 p-5 md:p-6">
                    <textarea wire:model="replyMessage" rows="5" placeholder="Buraya yazın…" class="ax-textarea min-h-[140px]"></textarea>
                    @error('replyMessage')<p class="ax-error">{{ $message }}</p>@enderror
                    <div class="flex items-center justify-between gap-2 border-t-2 border-slate-200 pt-4 dark:border-slate-600">
                        <button wire:click="askClose" type="button" class="ax-btn ax-btn-sm ax-btn-secondary">Talebi Kapat</button>
                        <button wire:click="sendReply" type="button" class="ax-btn ax-btn-primary">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                            Gönder
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="ax-card p-5 text-center">
                <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">Bu talep kapatılmış durumda.</p>
                <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                    <button wire:click="askReopen" type="button" class="ax-btn ax-btn-primary">Talebi Yeniden Aç</button>
                    <button wire:click="$set('view','create')" type="button" class="ax-btn ax-btn-ghost">veya yeni talep oluştur</button>
                </div>
            </div>
        @endif
    @endif
</div>

{{-- Confirm: Close --}}
<x-admin-modal state="showConfirmClose" maxWidth="sm">
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="mt-4 text-lg font-black text-slate-900 dark:text-slate-50">Talebi Kapat</h3>
        <p class="mt-2 text-sm leading-relaxed text-slate-700 dark:text-slate-400">Talebi kapatmak istediğinize emin misiniz? Sonradan yeniden açabilirsiniz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmClose" type="button" class="ax-btn" style="background: #475569; color: #fff;">Kapat</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Reopen --}}
<x-admin-modal state="showConfirmReopen" maxWidth="sm">
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 dark:bg-violet-900/30 dark:text-violet-400">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
        </div>
        <h3 class="mt-4 text-lg font-black text-slate-900 dark:text-slate-50">Yeniden Aç</h3>
        <p class="mt-2 text-sm leading-relaxed text-slate-700 dark:text-slate-400">Talep tekrar açık duruma getirilecek.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmReopen" type="button" class="ax-btn ax-btn-primary">Yeniden Aç</button>
    </x-slot:footer>
</x-admin-modal>
</div>
