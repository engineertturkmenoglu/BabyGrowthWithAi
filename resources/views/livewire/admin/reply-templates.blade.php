<div>
<x-admin-shell title="Hazır Yanıt Şablonları" subtitle="Sık kullandığın yanıtları kaydet ve destek panelinde tek tıkla ekle.">
    <x-slot:actions>
        <button wire:click="startNew" type="button"
                class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-500">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Yeni Şablon
        </button>
    </x-slot:actions>

    <div class="space-y-6">

        @if(session('admin_templates_success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-900/40 dark:bg-emerald-500/10 dark:text-emerald-300">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('admin_templates_success') }}</span>
            </div>
        @endif

        @if($templates->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="mt-4 text-base font-semibold text-slate-700 dark:text-slate-200">Henüz şablon yok</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">İlk hazır yanıtı oluşturarak başla.</p>
                <button wire:click="startNew" type="button"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Yeni Şablon
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($templates as $tpl)
                    <div wire:key="tpl-{{ $tpl->id }}"
                         class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-amber-700">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $tpl->title }}</h3>
                                <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                    @if($tpl->author){{ $tpl->author->name }} &middot; @endif
                                    {{ $tpl->updated_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        <p class="mt-4 line-clamp-4 flex-1 whitespace-pre-wrap text-xs leading-6 text-slate-600 dark:text-slate-300">{{ $tpl->body }}</p>
                        <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-4 dark:border-slate-800">
                            <button wire:click="askDelete({{ $tpl->id }})" type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100 dark:border-red-900/40 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20" title="Sil">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
                                Sil
                            </button>
                            <button wire:click="edit({{ $tpl->id }})" type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                Düzenle
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-admin-shell>

{{-- Edit/Create Modal --}}
<x-admin-modal state="showFormModal" maxWidth="lg" :title="$editingId ? 'Şablonu Düzenle' : 'Yeni Şablon'" subtitle="Markdown kullanmadan düz metin olarak yaz, satır sonları korunur.">
    <div class="space-y-4">
        <div>
            <label class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Başlık</label>
            <input wire:model="title" type="text" placeholder="ör. Şifre sıfırlama yardımı"
                   class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            @error('title')<p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">İçerik</label>
            <textarea wire:model="body" rows="10" placeholder="Yanıt metnini yazın…"
                      class="block w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-900 placeholder:text-slate-400 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"></textarea>
            @error('body')<p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            <p class="mt-1.5 text-[11px] text-slate-500 dark:text-slate-400">Bu metin destek panelinden tek tıkla yanıt alanına eklenecek.</p>
        </div>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">İptal</button>
        <button wire:click="save" type="button" class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-500">
            {{ $editingId ? 'Güncelle' : 'Kaydet' }}
        </button>
    </x-slot:footer>
</x-admin-modal>

{{-- Delete Confirmation Modal --}}
<x-admin-modal state="showConfirmDelete" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-100 text-red-600 dark:bg-red-500/10 dark:text-red-400">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">Şablonu sil?</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Bu işlem geri alınamaz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">İptal</button>
        <button wire:click="confirmDelete" type="button" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-500">
            Evet, Sil
        </button>
    </x-slot:footer>
</x-admin-modal>
</div>
