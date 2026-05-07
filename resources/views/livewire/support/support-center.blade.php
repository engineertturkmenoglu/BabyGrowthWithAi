@php
$statusMap = [
    'open'        => ['label' => 'Açık',       'bg' => 'bg-sky-100 dark:bg-sky-900/40',          'text' => 'text-sky-700 dark:text-sky-300',         'dot' => 'bg-sky-500'],
    'in_progress' => ['label' => 'İşlemde',    'bg' => 'bg-amber-100 dark:bg-amber-900/40',       'text' => 'text-amber-700 dark:text-amber-300',     'dot' => 'bg-amber-500'],
    'answered'    => ['label' => 'Yanıtlandı', 'bg' => 'bg-emerald-100 dark:bg-emerald-900/40',   'text' => 'text-emerald-700 dark:text-emerald-300', 'dot' => 'bg-emerald-500'],
    'closed'      => ['label' => 'Kapatıldı',  'bg' => 'bg-slate-100 dark:bg-stone-700/60',       'text' => 'text-slate-500 dark:text-stone-400',     'dot' => 'bg-slate-400'],
];
$priorityMap = [
    'low'    => ['label' => 'Düşük',  'bg' => 'bg-slate-100 dark:bg-stone-700/60', 'text' => 'text-slate-500 dark:text-stone-400'],
    'normal' => ['label' => 'Normal', 'bg' => 'bg-blue-100 dark:bg-blue-900/40',   'text' => 'text-blue-700 dark:text-blue-300'],
    'high'   => ['label' => 'Yüksek', 'bg' => 'bg-amber-100 dark:bg-amber-900/40', 'text' => 'text-amber-700 dark:text-amber-300'],
    'urgent' => ['label' => 'Acil',   'bg' => 'bg-red-100 dark:bg-red-900/40',     'text' => 'text-red-700 dark:text-red-300'],
];
@endphp

<div class="mx-auto max-w-3xl space-y-5 pb-10">

    {{-- Flash --}}
    @if(session('support_success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-800/60 dark:bg-emerald-950/40">
            <svg class="h-5 w-5 shrink-0 text-emerald-500 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">{{ session('support_success') }}</p>
        </div>
    @endif

    @if(session('support_error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
             class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-800/60 dark:bg-red-950/40">
            <svg class="h-5 w-5 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
            </svg>
            <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ session('support_error') }}</p>
        </div>
    @endif

    {{-- ======================================================
         LIST VIEW
    ====================================================== --}}
    @if($view === 'list')

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Destek Merkezi</p>
                <h2 class="mt-0.5 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Destek Taleplerim</h2>
            </div>
            <button wire:click="$set('view','create')"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/25 transition hover:from-violet-500 hover:to-indigo-500">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Yeni Talep
            </button>
        </div>

        @if($tickets->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center dark:border-stone-700 dark:bg-stone-800/50">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 dark:bg-stone-700">
                    <svg class="h-7 w-7 text-slate-400 dark:text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-slate-700 dark:text-stone-200">Henüz destek talebiniz yok</p>
                <p class="mt-1 text-xs text-slate-400 dark:text-stone-500">Bir sorunuz mu var? Hemen talep oluşturabilirsiniz.</p>
                <button wire:click="$set('view','create')"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/20 transition hover:bg-violet-500">
                    Yeni Talep Oluştur
                </button>
            </div>
        @else
            <div class="space-y-2.5">
                @foreach($tickets as $ticket)
                    @php
                        $sm = $statusMap[$ticket->status] ?? $statusMap['open'];
                        $pm = $priorityMap[$ticket->priority] ?? $priorityMap['normal'];
                        $hasNewReply = $ticket->status === 'answered' && $ticket->last_replied_at;
                    @endphp
                    <button wire:click="openTicket({{ $ticket->id }})" wire:key="ticket-{{ $ticket->id }}"
                            class="group w-full rounded-2xl border bg-white p-4 text-left shadow-sm transition
                                {{ $hasNewReply
                                    ? 'border-emerald-200 dark:border-emerald-700/60'
                                    : 'border-slate-200 dark:border-stone-700/80' }}
                                hover:border-violet-300 hover:shadow-md dark:bg-stone-800/80 dark:hover:border-violet-600/50">
                        <div class="flex items-start gap-3">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-semibold text-slate-800 group-hover:text-violet-700 dark:text-stone-100 dark:group-hover:text-violet-300 transition-colors">
                                        {{ $ticket->subject }}
                                    </p>
                                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $sm['bg'] }} {{ $sm['text'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $sm['dot'] }}"></span>
                                        {{ $sm['label'] }}
                                    </span>
                                    @if($ticket->priority !== 'normal')
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $pm['bg'] }} {{ $pm['text'] }}">
                                            {{ $pm['label'] }}
                                        </span>
                                    @endif
                                    @if($hasNewReply)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Yeni yanıt
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1.5 line-clamp-1 text-xs text-slate-500 dark:text-stone-400">{{ $ticket->message }}</p>
                                <p class="mt-1 text-[11px] text-slate-400 dark:text-stone-500">
                                    {{ $ticket->created_at->diffForHumans() }}
                                    @if(($ticket->replies_count ?? 0) > 0)
                                        • {{ $ticket->replies_count }} yanıt
                                    @endif
                                </p>
                            </div>
                            <svg class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:text-violet-400 dark:text-stone-600 dark:group-hover:text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </div>
                    </button>
                @endforeach
            </div>
        @endif

    {{-- ======================================================
         CREATE VIEW
    ====================================================== --}}
    @elseif($view === 'create')

        <div class="flex items-center gap-3">
            <button wire:click="goBack"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:bg-slate-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-400 dark:hover:bg-stone-700/80">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </button>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Destek Merkezi</p>
                <h2 class="mt-0.5 text-xl font-bold text-slate-900 dark:text-white">Yeni Destek Talebi</h2>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-stone-700/80 dark:bg-stone-800/80">
            <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-3.5 dark:border-stone-700/60 dark:bg-stone-900/30">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Talep Formu</p>
            </div>
            <div class="space-y-5 p-5">
                {{-- Subject --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-600 dark:text-stone-300">
                        Konu <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="subject" type="text" placeholder="Talebinizin konusunu kısaca yazın…"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white dark:placeholder-stone-500 dark:focus:border-violet-500 dark:focus:bg-stone-700/80">
                    @error('subject')
                        <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Priority --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-600 dark:text-stone-300">Öncelik</label>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach(['low' => 'Düşük', 'normal' => 'Normal', 'high' => 'Yüksek', 'urgent' => 'Acil'] as $val => $label)
                            <button type="button" wire:click="$set('priority','{{ $val }}')"
                                    class="rounded-xl border px-3 py-2 text-xs font-semibold transition
                                        {{ $priority === $val
                                            ? 'border-violet-400 bg-violet-50 text-violet-700 dark:border-violet-500 dark:bg-violet-900/30 dark:text-violet-300 ring-1 ring-violet-400/30'
                                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50 dark:border-stone-600 dark:bg-stone-700/50 dark:text-stone-300 dark:hover:bg-stone-700' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Message --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-600 dark:text-stone-300">
                        Mesajınız <span class="text-red-500">*</span>
                    </label>
                    <textarea wire:model="message" rows="6" placeholder="Sorununuzu veya talebinizi detaylı şekilde açıklayın…"
                              class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white dark:placeholder-stone-500 dark:focus:border-violet-500 dark:focus:bg-stone-700/80"></textarea>
                    @error('message')
                        <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4 dark:border-stone-700/60">
                    <button wire:click="goBack" type="button"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50 dark:border-stone-600 dark:bg-stone-700/50 dark:text-stone-300 dark:hover:bg-stone-700">
                        İptal
                    </button>
                    <button wire:click="createTicket" type="button"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/25 transition hover:from-violet-500 hover:to-indigo-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                        </svg>
                        Talebi Gönder
                    </button>
                </div>
            </div>
        </div>

    {{-- ======================================================
         DETAIL VIEW
    ====================================================== --}}
    @elseif($view === 'detail' && $activeTicket)

        @php
            $sm = $statusMap[$activeTicket->status] ?? $statusMap['open'];
        @endphp

        {{-- Header --}}
        <div class="flex items-start gap-3">
            <button wire:click="goBack"
                    class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:bg-slate-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-400 dark:hover:bg-stone-700/80">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </button>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-mono font-medium text-slate-400 dark:text-stone-500">#{{ $activeTicket->id }}</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $sm['bg'] }} {{ $sm['text'] }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $sm['dot'] }}"></span>
                        {{ $sm['label'] }}
                    </span>
                </div>
                <h2 class="mt-1 text-xl font-bold text-slate-900 dark:text-white">{{ $activeTicket->subject }}</h2>
            </div>
        </div>

        {{-- Original message --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-stone-700/80 dark:bg-stone-800/80">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-3.5 dark:border-stone-700/60 dark:bg-stone-900/30">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-indigo-600 text-xs font-bold text-white shadow-sm shadow-violet-500/30">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-800 dark:text-stone-100">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-400 dark:text-stone-500">{{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
            <div class="px-5 py-4">
                <p class="whitespace-pre-wrap text-sm leading-relaxed text-slate-700 dark:text-stone-300">{{ $activeTicket->message }}</p>
            </div>
        </div>

        {{-- Replies --}}
        @foreach($replies as $reply)
            @php $isAdminReply = $reply->is_admin; @endphp
            <div class="overflow-hidden rounded-2xl border shadow-sm
                {{ $isAdminReply ? 'border-violet-200 dark:border-violet-700/60' : 'border-slate-200 dark:border-stone-700/80' }}
                {{ $isAdminReply ? 'bg-gradient-to-b from-violet-50 to-white dark:from-violet-900/20 dark:to-stone-800/80' : 'bg-white dark:bg-stone-800/80' }}">
                <div class="flex items-center gap-3 border-b px-5 py-3.5
                    {{ $isAdminReply ? 'border-violet-100 bg-violet-50/80 dark:border-violet-800/40 dark:bg-violet-900/30' : 'border-slate-100 bg-slate-50/80 dark:border-stone-700/60 dark:bg-stone-900/30' }}">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold
                        {{ $isAdminReply ? 'bg-gradient-to-br from-violet-500 to-indigo-600 text-white shadow-sm shadow-violet-500/30' : 'bg-gradient-to-br from-slate-400 to-slate-600 text-white dark:from-stone-500 dark:to-stone-700' }}">
                        {{ $isAdminReply ? 'A' : mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-sm font-semibold {{ $isAdminReply ? 'text-violet-700 dark:text-violet-300' : 'text-slate-800 dark:text-stone-100' }}">
                                {{ $isAdminReply ? 'Destek Ekibi' : auth()->user()->name }}
                            </p>
                            @if($isAdminReply)
                                <span class="rounded-full bg-violet-100 px-2 py-0.5 text-[10px] font-semibold text-violet-600 dark:bg-violet-900/50 dark:text-violet-400">Resmi Yanıt</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-400 dark:text-stone-500">{{ $reply->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="px-5 py-4">
                    <p class="whitespace-pre-wrap text-sm leading-relaxed text-slate-700 dark:text-stone-300">{{ $reply->message }}</p>
                </div>
            </div>
        @endforeach

        {{-- Reply form or closed notice --}}
        @if($activeTicket->status !== 'closed')
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-stone-700/80 dark:bg-stone-800/80">
                <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-3.5 dark:border-stone-700/60 dark:bg-stone-900/30">
                    <p class="text-sm font-semibold text-slate-700 dark:text-stone-200">Yanıtla</p>
                </div>
                <div class="p-5">
                    <textarea wire:model="replyMessage" rows="4" placeholder="Mesajınızı yazın…"
                              class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white dark:placeholder-stone-500 dark:focus:border-violet-500 dark:focus:bg-stone-700/80"></textarea>
                    @error('replyMessage')
                        <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                    <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-4 dark:border-stone-700/60">
                        <button x-data
                                @click="if (confirm('Talebi kapatmak istediğinize emin misiniz? Bundan sonra yanıt gönderemezsiniz.')) $wire.closeTicket()"
                                type="button"
                                class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-50 dark:border-stone-600 dark:text-stone-400 dark:hover:bg-stone-700/50">
                            Talebi Kapat
                        </button>
                        <button wire:click="sendReply" type="button"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/25 transition hover:from-violet-500 hover:to-indigo-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                            </svg>
                            Gönder
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 p-5 text-center dark:border-stone-700 dark:bg-stone-800/40">
                <p class="text-sm text-slate-500 dark:text-stone-400">Bu talep kapatılmış durumda.</p>
                <div class="mt-3 flex items-center justify-center gap-3">
                    <button wire:click="reopenTicket" type="button"
                            class="rounded-xl bg-violet-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-violet-500">
                        Talebi Yeniden Aç
                    </button>
                    <button wire:click="$set('view','create')" type="button" class="text-sm font-semibold text-violet-600 hover:text-violet-500 dark:text-violet-400">
                        veya yeni talep oluştur →
                    </button>
                </div>
            </div>
        @endif

    @endif

</div>
