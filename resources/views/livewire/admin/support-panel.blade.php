<div class="space-y-6 pb-10">

    {{-- ======================== LIST VIEW ======================== --}}
    @if($view === 'list')

        {{-- Header --}}
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Admin Panel</p>
            <h2 class="mt-0.5 text-xl font-bold text-slate-900 dark:text-white">Destek Talepleri</h2>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
            @php
                $statItems = [
                    ['label' => 'Toplam', 'value' => $stats['total'], 'color' => 'slate'],
                    ['label' => 'Açık', 'value' => $stats['open'], 'color' => 'blue'],
                    ['label' => 'İşlemde', 'value' => $stats['in_progress'], 'color' => 'amber'],
                    ['label' => 'Yanıtlandı', 'value' => $stats['answered'], 'color' => 'emerald'],
                    ['label' => 'Kapatıldı', 'value' => $stats['closed'], 'color' => 'slate'],
                ];
            @endphp
            @foreach($statItems as $stat)
                <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $stat['value'] }}</p>
                    <p class="mt-0.5 text-xs font-medium text-slate-500 dark:text-stone-400">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Filters --}}
        <div class="flex flex-wrap items-center gap-2">
            <div class="relative flex-1 min-w-48">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input wire:model.live="search" type="text" placeholder="Kullanıcı veya konu ara..."
                       class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-4 text-sm text-slate-900 placeholder-slate-400 focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-800 dark:text-white dark:placeholder-stone-500">
            </div>
            <select wire:model.live="filterStatus"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-violet-400 focus:outline-none dark:border-stone-600 dark:bg-stone-800 dark:text-stone-200">
                <option value="">Tüm Durumlar</option>
                <option value="open">Açık</option>
                <option value="in_progress">İşlemde</option>
                <option value="answered">Yanıtlandı</option>
                <option value="closed">Kapatıldı</option>
            </select>
            <select wire:model.live="filterPriority"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-violet-400 focus:outline-none dark:border-stone-600 dark:bg-stone-800 dark:text-stone-200">
                <option value="">Tüm Öncelikler</option>
                <option value="low">Düşük</option>
                <option value="normal">Normal</option>
                <option value="high">Yüksek</option>
                <option value="urgent">Acil</option>
            </select>
        </div>

        {{-- Ticket list --}}
        @if($tickets->isEmpty())
            <div class="rounded-2xl border border-slate-200/90 bg-white p-10 text-center shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
                <p class="text-sm text-slate-500 dark:text-stone-400">Eşleşen destek talebi bulunamadı.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-stone-700/80">
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">#</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">Kullanıcı</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">Konu</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">Durum</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">Öncelik</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">Tarih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-stone-700/60">
                        @foreach($tickets as $ticket)
                            @php
                                $statusColors = ['open' => 'blue', 'in_progress' => 'amber', 'answered' => 'emerald', 'closed' => 'slate'];
                                $sc = $statusColors[$ticket->status] ?? 'slate';
                                $priorityColors = ['low' => 'slate', 'normal' => 'blue', 'high' => 'amber', 'urgent' => 'red'];
                                $pc = $priorityColors[$ticket->priority] ?? 'slate';
                            @endphp
                            <tr wire:click="openTicket({{ $ticket->id }})" wire:key="admin-ticket-{{ $ticket->id }}"
                                class="cursor-pointer transition hover:bg-slate-50 dark:hover:bg-stone-700/40">
                                <td class="px-4 py-3.5 text-xs font-mono text-slate-400 dark:text-stone-500">#{{ $ticket->id }}</td>
                                <td class="px-4 py-3.5">
                                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $ticket->user->name }}</p>
                                    <p class="text-[11px] text-slate-400 dark:text-stone-500">{{ $ticket->user->email }}</p>
                                </td>
                                <td class="max-w-xs px-4 py-3.5">
                                    <p class="truncate text-sm text-slate-700 dark:text-stone-200">{{ $ticket->subject }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold
                                        @if($sc === 'blue') bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                        @elseif($sc === 'amber') bg-amber-50 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300
                                        @elseif($sc === 'emerald') bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300
                                        @else bg-slate-100 text-slate-600 dark:bg-stone-700 dark:text-stone-300
                                        @endif">
                                        {{ $ticket->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold
                                        @if($pc === 'red') bg-red-50 text-red-700 dark:bg-red-900/40 dark:text-red-300
                                        @elseif($pc === 'amber') bg-amber-50 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300
                                        @elseif($pc === 'blue') bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                        @else bg-slate-100 text-slate-600 dark:bg-stone-700 dark:text-stone-300
                                        @endif">
                                        {{ $ticket->priorityLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-400 dark:text-stone-500">{{ $ticket->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    {{-- ======================== DETAIL VIEW ======================== --}}
    @elseif($view === 'detail' && $activeTicket)

        @php
            $statusColors = ['open' => 'blue', 'in_progress' => 'amber', 'answered' => 'emerald', 'closed' => 'slate'];
            $sc = $statusColors[$activeTicket->status] ?? 'slate';
        @endphp

        <div class="flex items-start gap-3">
            <button wire:click="goBack" class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm hover:bg-slate-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-400 dark:hover:bg-stone-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </button>
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Talep #{{ $activeTicket->id }}</p>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $activeTicket->subject }}</h2>
                <p class="mt-1 text-xs text-slate-500 dark:text-stone-400">
                    {{ $activeTicket->user->name }} &mdash; {{ $activeTicket->user->email }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- Left: Conversation --}}
            <div class="space-y-4 lg:col-span-2">

                {{-- Original message --}}
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
                    <div class="mb-3 flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-700 dark:bg-stone-600 dark:text-stone-100">
                            {{ substr($activeTicket->user->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $activeTicket->user->name }}</p>
                            <p class="text-[11px] text-slate-400">{{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <p class="whitespace-pre-wrap text-sm leading-relaxed text-slate-700 dark:text-stone-300">{{ $activeTicket->message }}</p>
                </div>

                {{-- Replies --}}
                @foreach($replies as $reply)
                    <div class="rounded-2xl border p-5 shadow-sm
                        {{ $reply->is_admin
                            ? 'border-violet-200/80 bg-violet-50/60 dark:border-violet-700/50 dark:bg-violet-900/20'
                            : 'border-slate-200/90 bg-white dark:border-stone-700/75 dark:bg-stone-800/80' }}">
                        <div class="mb-3 flex items-center gap-2.5">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold
                                {{ $reply->is_admin ? 'bg-violet-600 text-white' : 'bg-slate-200 text-slate-700 dark:bg-stone-600 dark:text-stone-100' }}">
                                {{ $reply->is_admin ? 'A' : substr($reply->user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 dark:text-white">
                                    {{ $reply->is_admin ? 'Admin ('.$reply->user->name.')' : $reply->user->name }}
                                </p>
                                <p class="text-[11px] text-slate-400">{{ $reply->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <p class="whitespace-pre-wrap text-sm leading-relaxed text-slate-700 dark:text-stone-300">{{ $reply->message }}</p>
                    </div>
                @endforeach

                {{-- Reply form --}}
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
                    <p class="mb-3 text-sm font-semibold text-slate-700 dark:text-stone-200">Admin Yanıtı</p>
                    <textarea wire:model="replyMessage" rows="5" placeholder="Kullanıcıya yanıt yazın..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-400/20 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white dark:placeholder-stone-500 dark:focus:border-violet-500 resize-none"></textarea>
                    @error('replyMessage') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    <div class="mt-3 flex justify-end">
                        <button wire:click="sendReply" type="button"
                                class="flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/25 hover:from-violet-500 hover:to-indigo-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                            </svg>
                            Yanıtı Gönder
                        </button>
                    </div>
                </div>
            </div>

            {{-- Right: Ticket info --}}
            <div class="space-y-4">
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
                    <p class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">Talep Bilgileri</p>

                    <div class="space-y-4">
                        <div>
                            <p class="mb-1.5 text-xs font-medium text-slate-500 dark:text-stone-400">Durum</p>
                            <select wire:model.live="newStatus" wire:change="updateStatus"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:border-violet-400 focus:outline-none dark:border-stone-600 dark:bg-stone-700/50 dark:text-stone-200">
                                <option value="open">Açık</option>
                                <option value="in_progress">İşlemde</option>
                                <option value="answered">Yanıtlandı</option>
                                <option value="closed">Kapatıldı</option>
                            </select>
                        </div>

                        <div>
                            <p class="mb-1.5 text-xs font-medium text-slate-500 dark:text-stone-400">Öncelik</p>
                            <select wire:model.live="newPriority" wire:change="updatePriority"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:border-violet-400 focus:outline-none dark:border-stone-600 dark:bg-stone-700/50 dark:text-stone-200">
                                <option value="low">Düşük</option>
                                <option value="normal">Normal</option>
                                <option value="high">Yüksek</option>
                                <option value="urgent">Acil</option>
                            </select>
                        </div>

                        <div class="pt-2 border-t border-slate-100 dark:border-stone-700/60 space-y-2">
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-500 dark:text-stone-400">Oluşturulma</span>
                                <span class="font-medium text-slate-700 dark:text-stone-200">{{ $activeTicket->created_at->format('d M Y') }}</span>
                            </div>
                            @if($activeTicket->last_replied_at)
                                <div class="flex justify-between text-xs">
                                    <span class="text-slate-500 dark:text-stone-400">Son Yanıt</span>
                                    <span class="font-medium text-slate-700 dark:text-stone-200">{{ $activeTicket->last_replied_at->diffForHumans() }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-500 dark:text-stone-400">Yanıt Sayısı</span>
                                <span class="font-medium text-slate-700 dark:text-stone-200">{{ $replies->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- User info card --}}
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-stone-700/75 dark:bg-stone-800/80">
                    <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">Kullanıcı</p>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-700 dark:bg-stone-600 dark:text-stone-100">
                            {{ substr($activeTicket->user->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800 dark:text-white">{{ $activeTicket->user->name }}</p>
                            <p class="truncate text-xs text-slate-500 dark:text-stone-400">{{ $activeTicket->user->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endif

</div>
