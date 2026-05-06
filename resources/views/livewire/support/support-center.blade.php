<div class="max-w-3xl mx-auto space-y-6 pb-10">

    {{-- Flash message --}}
    @if(session('support_success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-800/60 dark:bg-emerald-950/40"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
            <svg class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">{{ session('support_success') }}</p>
        </div>
    @endif

    {{-- ======================== LIST VIEW ======================== --}}
    @if($view === 'list')

        {{-- Header --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Destek Merkezi</p>
                <h2 class="mt-0.5 text-xl font-bold text-slate-900 dark:text-white">Destek Taleplerim</h2>
            </div>
            <button wire:click="$set('view','create')"
                    class="flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/25 transition hover:from-violet-500 hover:to-indigo-500">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Yeni Talep
            </button>
        </div>

        {{-- Ticket list --}}
        @if($tickets->isEmpty())
            <div class="rounded-2xl border border-slate-200/90 bg-white p-10 text-center shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 dark:bg-stone-700">
                    <svg class="h-7 w-7 text-slate-400 dark:text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-slate-700 dark:text-stone-200">Henüz destek talebiniz yok</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-stone-400">Bir sorunuz mu var? Yeni talep oluşturabilirsiniz.</p>
                <button wire:click="$set('view','create')"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-500">
                    Yeni Talep Oluştur
                </button>
            </div>
        @else
            <div class="space-y-3">
                @foreach($tickets as $ticket)
                    @php
                        $statusColors = ['open' => 'blue', 'in_progress' => 'amber', 'answered' => 'emerald', 'closed' => 'slate'];
                        $sc = $statusColors[$ticket->status] ?? 'slate';
                        $priorityColors = ['low' => 'slate', 'normal' => 'blue', 'high' => 'amber', 'urgent' => 'red'];
                        $pc = $priorityColors[$ticket->priority] ?? 'slate';
                    @endphp
                    <button wire:click="openTicket({{ $ticket->id }})" wire:key="ticket-{{ $ticket->id }}"
                            class="w-full text-left rounded-2xl border border-slate-200/90 bg-white px-5 py-4 shadow-sm transition hover:border-violet-300 hover:shadow-md dark:border-stone-700/75 dark:bg-stone-800/80 dark:hover:border-violet-600/50">
                        <div class="flex items-start gap-3">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $ticket->subject }}</p>
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold
                                        @if($sc === 'blue') bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                        @elseif($sc === 'amber') bg-amber-50 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300
                                        @elseif($sc === 'emerald') bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300
                                        @else bg-slate-100 text-slate-600 dark:bg-stone-700 dark:text-stone-300
                                        @endif">
                                        {{ $ticket->statusLabel() }}
                                    </span>
                                    @if($ticket->priority !== 'normal')
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold
                                            @if($pc === 'red') bg-red-50 text-red-700 dark:bg-red-900/40 dark:text-red-300
                                            @elseif($pc === 'amber') bg-amber-50 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300
                                            @else bg-slate-100 text-slate-600 dark:bg-stone-700 dark:text-stone-300
                                            @endif">
                                            {{ $ticket->priorityLabel() }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1 line-clamp-1 text-xs text-slate-500 dark:text-stone-400">{{ $ticket->message }}</p>
                                <p class="mt-1.5 text-[11px] text-slate-400 dark:text-stone-500">{{ $ticket->created_at->diffForHumans() }}</p>
                            </div>
                            <svg class="h-4 w-4 shrink-0 text-slate-400 dark:text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </div>
                    </button>
                @endforeach
            </div>
        @endif

    {{-- ======================== CREATE VIEW ======================== --}}
    @elseif($view === 'create')

        <div class="flex items-center gap-3">
            <button wire:click="goBack" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm hover:bg-slate-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-400 dark:hover:bg-stone-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </button>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Destek Merkezi</p>
                <h2 class="mt-0.5 text-xl font-bold text-slate-900 dark:text-white">Yeni Destek Talebi</h2>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
            <div class="space-y-5">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-stone-200">Konu <span class="text-red-500">*</span></label>
                    <input wire:model="subject" type="text" placeholder="Talebinizin konusunu kısaca yazın..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white dark:placeholder-stone-500 dark:focus:border-violet-500">
                    @error('subject') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-stone-200">Öncelik</label>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach(['low' => 'Düşük', 'normal' => 'Normal', 'high' => 'Yüksek', 'urgent' => 'Acil'] as $val => $label)
                            <button type="button" wire:click="$set('priority','{{ $val }}')"
                                    class="rounded-xl border px-3 py-2 text-xs font-semibold transition
                                        {{ $priority === $val
                                            ? 'border-violet-400 bg-violet-50 text-violet-700 dark:border-violet-500 dark:bg-violet-900/30 dark:text-violet-300'
                                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 dark:border-stone-600 dark:bg-stone-700/50 dark:text-stone-300' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-stone-200">Mesajınız <span class="text-red-500">*</span></label>
                    <textarea wire:model="message" rows="6" placeholder="Sorununuzu veya talebinizi detaylı şekilde açıklayın..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white dark:placeholder-stone-500 dark:focus:border-violet-500 resize-none"></textarea>
                    @error('message') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button wire:click="goBack" type="button"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-50 dark:border-stone-600 dark:bg-stone-700/50 dark:text-stone-300">
                        İptal
                    </button>
                    <button wire:click="createTicket" type="button"
                            class="flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/25 transition hover:from-violet-500 hover:to-indigo-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                        </svg>
                        Talebi Gönder
                    </button>
                </div>
            </div>
        </div>

    {{-- ======================== DETAIL VIEW ======================== --}}
    @elseif($view === 'detail' && $activeTicket)

        @php
            $statusColors = ['open' => 'blue', 'in_progress' => 'amber', 'answered' => 'emerald', 'closed' => 'slate'];
            $sc = $statusColors[$activeTicket->status] ?? 'slate';
        @endphp

        <div class="flex items-center gap-3">
            <button wire:click="goBack" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm hover:bg-slate-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-400 dark:hover:bg-stone-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </button>
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Talep #{{ $activeTicket->id }}</p>
                <h2 class="truncate text-lg font-bold text-slate-900 dark:text-white">{{ $activeTicket->subject }}</h2>
            </div>
            <span class="shrink-0 inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold
                @if($sc === 'blue') bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                @elseif($sc === 'amber') bg-amber-50 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300
                @elseif($sc === 'emerald') bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300
                @else bg-slate-100 text-slate-600 dark:bg-stone-700 dark:text-stone-300
                @endif">
                {{ $activeTicket->statusLabel() }}
            </span>
        </div>

        {{-- Original message --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
            <div class="mb-3 flex items-center gap-2.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-violet-100 text-sm font-bold text-violet-700 dark:bg-violet-900/40 dark:text-violet-300">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-400">{{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
            <p class="whitespace-pre-wrap text-sm leading-relaxed text-slate-700 dark:text-stone-300">{{ $activeTicket->message }}</p>
        </div>

        {{-- Replies --}}
        @if($replies->isNotEmpty())
            <div class="space-y-3">
                @foreach($replies as $reply)
                    <div class="rounded-2xl border p-5 shadow-sm
                        {{ $reply->is_admin
                            ? 'border-violet-200/80 bg-violet-50/60 dark:border-violet-700/50 dark:bg-violet-900/20'
                            : 'border-slate-200/90 bg-white dark:border-stone-700/75 dark:bg-stone-800/80' }}">
                        <div class="mb-3 flex items-center gap-2.5">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold
                                {{ $reply->is_admin
                                    ? 'bg-violet-600 text-white'
                                    : 'bg-slate-100 text-slate-700 dark:bg-stone-700 dark:text-stone-200' }}">
                                {{ $reply->is_admin ? 'D' : substr($reply->user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 dark:text-white">
                                    {{ $reply->is_admin ? 'Destek Ekibi' : $reply->user->name }}
                                </p>
                                <p class="text-[11px] text-slate-400">{{ $reply->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <p class="whitespace-pre-wrap text-sm leading-relaxed text-slate-700 dark:text-stone-300">{{ $reply->message }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Reply form (only if not closed) --}}
        @if($activeTicket->status !== 'closed')
            <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
                <p class="mb-3 text-sm font-semibold text-slate-700 dark:text-stone-200">Yanıtla</p>
                <textarea wire:model="replyMessage" rows="4" placeholder="Mesajınızı yazın..."
                          class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white dark:placeholder-stone-500 dark:focus:border-violet-500 resize-none"></textarea>
                @error('replyMessage') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                <div class="mt-3 flex items-center justify-between gap-3">
                    <button wire:click="closeTicket" type="button"
                            class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-50 dark:border-stone-600 dark:text-stone-400">
                        Talebi Kapat
                    </button>
                    <button wire:click="sendReply" type="button"
                            class="flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-violet-500/25 hover:from-violet-500 hover:to-indigo-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                        </svg>
                        Gönder
                    </button>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-slate-200/60 bg-slate-50 p-4 text-center dark:border-stone-700/50 dark:bg-stone-800/40">
                <p class="text-sm text-slate-500 dark:text-stone-400">Bu talep kapatılmış. Yeni bir sorun için yeni talep oluşturabilirsiniz.</p>
            </div>
        @endif

    @endif

</div>
