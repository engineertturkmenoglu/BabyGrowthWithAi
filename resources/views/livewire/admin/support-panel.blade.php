@php
use Carbon\Carbon;

$statusMap = [
    'open'        => ['label' => 'Açık',       'bg' => 'bg-sky-100 dark:bg-sky-900/40',     'text' => 'text-sky-700 dark:text-sky-300',     'dot' => 'bg-sky-500'],
    'in_progress' => ['label' => 'İşlemde',    'bg' => 'bg-amber-100 dark:bg-amber-900/40', 'text' => 'text-amber-700 dark:text-amber-300', 'dot' => 'bg-amber-500'],
    'answered'    => ['label' => 'Yanıtlandı', 'bg' => 'bg-emerald-100 dark:bg-emerald-900/40', 'text' => 'text-emerald-700 dark:text-emerald-300', 'dot' => 'bg-emerald-500'],
    'closed'      => ['label' => 'Kapatıldı',  'bg' => 'bg-slate-100 dark:bg-stone-700/60', 'text' => 'text-slate-500 dark:text-stone-400', 'dot' => 'bg-slate-400'],
];
$priorityMap = [
    'low'    => ['label' => 'Düşük',  'bg' => 'bg-slate-100 dark:bg-stone-700/60', 'text' => 'text-slate-500 dark:text-stone-400'],
    'normal' => ['label' => 'Normal', 'bg' => 'bg-blue-100 dark:bg-blue-900/40',   'text' => 'text-blue-700 dark:text-blue-300'],
    'high'   => ['label' => 'Yüksek', 'bg' => 'bg-amber-100 dark:bg-amber-900/40', 'text' => 'text-amber-700 dark:text-amber-300'],
    'urgent' => ['label' => 'Acil',   'bg' => 'bg-red-100 dark:bg-red-900/40',     'text' => 'text-red-700 dark:text-red-300'],
];
@endphp

<div class="space-y-5 pb-10">

    {{-- ======================================================
         LIST VIEW
    ====================================================== --}}
    @if($view === 'list')

        {{-- Page header --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Admin Panel</p>
                <h2 class="mt-0.5 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Destek Talepleri</h2>
            </div>
        </div>

        {{-- Stats row --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
            @foreach([
                ['Toplam',     $stats['total'],       'text-slate-900 dark:text-white',           'border-slate-300 dark:border-stone-600'],
                ['Açık',       $stats['open'],        'text-sky-600 dark:text-sky-400',           'border-sky-300 dark:border-sky-700'],
                ['İşlemde',    $stats['in_progress'], 'text-amber-600 dark:text-amber-400',       'border-amber-300 dark:border-amber-700'],
                ['Yanıtlandı', $stats['answered'],    'text-emerald-600 dark:text-emerald-400',   'border-emerald-300 dark:border-emerald-700'],
                ['Kapatıldı',  $stats['closed'],      'text-slate-400 dark:text-stone-500',       'border-slate-200 dark:border-stone-700'],
            ] as [$label, $value, $numColor, $borderColor])
                <div class="rounded-2xl border-l-4 {{ $borderColor }} bg-white px-4 py-3.5 shadow-sm dark:bg-stone-800/80 ring-1 ring-black/5 dark:ring-white/5">
                    <p class="text-2xl font-extrabold tabular-nums {{ $numColor }}">{{ $value }}</p>
                    <p class="mt-0.5 text-xs font-medium text-slate-500 dark:text-stone-400">{{ $label }}</p>
                </div>
            @endforeach
        </div>

        {{-- Filters --}}
        <div class="flex flex-wrap items-center gap-2">
            <div class="relative min-w-0 flex-1" style="min-width:200px">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400 dark:text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Kullanıcı veya konu ara…"
                       class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-4 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-800/90 dark:text-white dark:placeholder-stone-500 dark:focus:border-violet-500">
            </div>
            <select wire:model.live="filterStatus"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition focus:border-violet-400 focus:outline-none dark:border-stone-600 dark:bg-stone-800/90 dark:text-stone-200">
                <option value="">Tüm Durumlar</option>
                <option value="open">Açık</option>
                <option value="in_progress">İşlemde</option>
                <option value="answered">Yanıtlandı</option>
                <option value="closed">Kapatıldı</option>
            </select>
            <select wire:model.live="filterPriority"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition focus:border-violet-400 focus:outline-none dark:border-stone-600 dark:bg-stone-800/90 dark:text-stone-200">
                <option value="">Tüm Öncelikler</option>
                <option value="low">Düşük</option>
                <option value="normal">Normal</option>
                <option value="high">Yüksek</option>
                <option value="urgent">Acil</option>
            </select>
        </div>

        {{-- Ticket list --}}
        @if($tickets->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center dark:border-stone-700 dark:bg-stone-800/50">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 dark:bg-stone-700">
                    <svg class="h-7 w-7 text-slate-400 dark:text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-slate-700 dark:text-stone-200">Talep bulunamadı</p>
                <p class="mt-1 text-xs text-slate-400 dark:text-stone-500">Filtreleri değiştirmeyi deneyin</p>
            </div>
        @else
            {{-- Desktop table --}}
            <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-stone-700/80 dark:bg-stone-800/80 sm:block">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/80 dark:border-stone-700/80 dark:bg-stone-900/40">
                            <th class="py-3 pl-5 pr-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">#</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Kullanıcı</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Konu</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Durum</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Öncelik</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Tarih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-stone-700/60">
                        @foreach($tickets as $ticket)
                            @php
                                $sm = $statusMap[$ticket->status] ?? $statusMap['open'];
                                $pm = $priorityMap[$ticket->priority] ?? $priorityMap['normal'];
                                $isNew = ! $ticket->last_replied_at && $ticket->status === 'open';
                            @endphp
                            <tr wire:click="openTicket({{ $ticket->id }})" wire:key="t-{{ $ticket->id }}"
                                class="group cursor-pointer transition-colors hover:bg-slate-50/80 dark:hover:bg-stone-700/30">
                                <td class="py-4 pl-5 pr-3">
                                    <span class="font-mono text-xs text-slate-400 dark:text-stone-500">#{{ $ticket->id }}</span>
                                    @if($isNew)
                                        <span class="ml-1 inline-block h-2 w-2 rounded-full bg-sky-500"></span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-slate-400 to-slate-600 text-xs font-bold text-white dark:from-stone-500 dark:to-stone-700">
                                            {{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-800 dark:text-stone-100">{{ $ticket->user->name }}</p>
                                            <p class="truncate text-[11px] text-slate-400 dark:text-stone-500">{{ $ticket->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="max-w-xs px-4 py-4">
                                    <p class="truncate text-sm font-medium text-slate-700 dark:text-stone-200">{{ $ticket->subject }}</p>
                                    @if($ticket->replies_count ?? false)
                                        <p class="mt-0.5 text-[11px] text-slate-400 dark:text-stone-500">{{ $ticket->replies_count }} yanıt</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $sm['bg'] }} {{ $sm['text'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $sm['dot'] }}"></span>
                                        {{ $sm['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $pm['bg'] }} {{ $pm['text'] }}">
                                        {{ $pm['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs text-slate-400 dark:text-stone-500">
                                    {{ $ticket->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <div class="space-y-2.5 sm:hidden">
                @foreach($tickets as $ticket)
                    @php
                        $sm = $statusMap[$ticket->status] ?? $statusMap['open'];
                        $pm = $priorityMap[$ticket->priority] ?? $priorityMap['normal'];
                    @endphp
                    <button wire:click="openTicket({{ $ticket->id }})" wire:key="m-{{ $ticket->id }}"
                            class="w-full rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-violet-300 dark:border-stone-700/80 dark:bg-stone-800/80 dark:hover:border-violet-600/50">
                        <div class="flex items-start justify-between gap-3">
                            <p class="flex-1 text-sm font-semibold text-slate-800 dark:text-stone-100">{{ $ticket->subject }}</p>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $sm['bg'] }} {{ $sm['text'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $sm['dot'] }}"></span>
                                {{ $sm['label'] }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500 dark:text-stone-400">{{ $ticket->user->name }} &bull; {{ $ticket->created_at->diffForHumans() }}</p>
                    </button>
                @endforeach
            </div>
        @endif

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
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Talep #{{ $activeTicket->id }}</p>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $sm['bg'] }} {{ $sm['text'] }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $sm['dot'] }}"></span>
                        {{ $sm['label'] }}
                    </span>
                </div>
                <h2 class="mt-1 text-xl font-bold text-slate-900 dark:text-white">{{ $activeTicket->subject }}</h2>
                <p class="mt-1 text-xs text-slate-400 dark:text-stone-500">{{ $activeTicket->user->name }} &mdash; {{ $activeTicket->user->email }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

            {{-- ---- Left: conversation ---- --}}
            <div class="space-y-4 lg:col-span-2">

                {{-- Original message --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-stone-700/80 dark:bg-stone-800/80">
                    <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-3.5 dark:border-stone-700/60 dark:bg-stone-900/30">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-slate-400 to-slate-600 text-xs font-bold text-white dark:from-stone-500 dark:to-stone-700">
                            {{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800 dark:text-stone-100">{{ $activeTicket->user->name }}</p>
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
                        {{ $isAdminReply
                            ? 'border-violet-200 dark:border-violet-700/60'
                            : 'border-slate-200 dark:border-stone-700/80' }}
                        {{ $isAdminReply
                            ? 'bg-gradient-to-b from-violet-50 to-white dark:from-violet-900/20 dark:to-stone-800/80'
                            : 'bg-white dark:bg-stone-800/80' }}">
                        <div class="flex items-center gap-3 border-b px-5 py-3.5
                            {{ $isAdminReply
                                ? 'border-violet-100 bg-violet-50/80 dark:border-violet-800/40 dark:bg-violet-900/30'
                                : 'border-slate-100 bg-slate-50/80 dark:border-stone-700/60 dark:bg-stone-900/30' }}">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold
                                {{ $isAdminReply
                                    ? 'bg-gradient-to-br from-violet-500 to-indigo-600 text-white shadow-sm shadow-violet-500/30'
                                    : 'bg-gradient-to-br from-slate-400 to-slate-600 text-white dark:from-stone-500 dark:to-stone-700' }}">
                                {{ $isAdminReply ? 'A' : mb_strtoupper(mb_substr($reply->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-semibold {{ $isAdminReply ? 'text-violet-700 dark:text-violet-300' : 'text-slate-800 dark:text-stone-100' }}">
                                        {{ $isAdminReply ? 'Destek Ekibi' : $reply->user->name }}
                                    </p>
                                    @if($isAdminReply)
                                        <span class="rounded-full bg-violet-100 px-2 py-0.5 text-[10px] font-semibold text-violet-600 dark:bg-violet-900/50 dark:text-violet-400">Admin</span>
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

                {{-- Reply form --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-stone-700/80 dark:bg-stone-800/80">
                    <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-3.5 dark:border-stone-700/60 dark:bg-stone-900/30">
                        <p class="text-sm font-semibold text-slate-700 dark:text-stone-200">Admin Yanıtı Yaz</p>
                    </div>
                    <div class="p-5">
                        <textarea wire:model="replyMessage" rows="5" placeholder="Kullanıcıya yanıtınızı yazın…"
                                  class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white dark:placeholder-stone-500 dark:focus:border-violet-500 dark:focus:bg-stone-700/80"></textarea>
                        @error('replyMessage')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-red-500">
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <div class="mt-4 flex justify-end">
                            <button wire:click="sendReply" type="button"
                                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/25 transition hover:from-violet-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-violet-500/50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                                </svg>
                                Yanıtı Gönder
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ---- Right: sidebar ---- --}}
            <div class="space-y-4">

                {{-- Ticket controls --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-stone-700/80 dark:bg-stone-800/80">
                    <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-3.5 dark:border-stone-700/60 dark:bg-stone-900/30">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Talep Yönetimi</p>
                    </div>
                    <div class="space-y-4 p-5">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-600 dark:text-stone-300">Durum</label>
                            <select wire:model.live="newStatus" wire:change="updateStatus"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-medium text-slate-700 transition focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/60 dark:text-stone-200 dark:focus:border-violet-500">
                                <option value="open">Açık</option>
                                <option value="in_progress">İşlemde</option>
                                <option value="answered">Yanıtlandı</option>
                                <option value="closed">Kapatıldı</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-600 dark:text-stone-300">Öncelik</label>
                            <select wire:model.live="newPriority" wire:change="updatePriority"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-medium text-slate-700 transition focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/60 dark:text-stone-200 dark:focus:border-violet-500">
                                <option value="low">Düşük</option>
                                <option value="normal">Normal</option>
                                <option value="high">Yüksek</option>
                                <option value="urgent">Acil</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Meta info --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-stone-700/80 dark:bg-stone-800/80">
                    <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-3.5 dark:border-stone-700/60 dark:bg-stone-900/30">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Talep Bilgileri</p>
                    </div>
                    <div class="divide-y divide-slate-100 dark:divide-stone-700/60">
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-slate-500 dark:text-stone-400">Oluşturulma</span>
                            <span class="text-xs font-medium text-slate-700 dark:text-stone-200">{{ $activeTicket->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-slate-500 dark:text-stone-400">Son Yanıt</span>
                            <span class="text-xs font-medium text-slate-700 dark:text-stone-200">
                                {{ $activeTicket->last_replied_at ? $activeTicket->last_replied_at->diffForHumans() : '—' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-slate-500 dark:text-stone-400">Yanıt Sayısı</span>
                            <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ $replies->count() }}</span>
                        </div>
                    </div>
                </div>

                {{-- User card --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-stone-700/80 dark:bg-stone-800/80">
                    <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-3.5 dark:border-stone-700/60 dark:bg-stone-900/30">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-stone-500">Kullanıcı</p>
                    </div>
                    <div class="flex items-center gap-3 p-5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-slate-400 to-slate-600 text-sm font-bold text-white shadow-sm dark:from-stone-500 dark:to-stone-700">
                            {{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800 dark:text-stone-100">{{ $activeTicket->user->name }}</p>
                            <p class="truncate text-xs text-slate-400 dark:text-stone-500">{{ $activeTicket->user->email }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    @endif

</div>
