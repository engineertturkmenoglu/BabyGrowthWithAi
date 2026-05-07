<div>
<x-admin-shell title="Hazır Yanıt Şablonları" subtitle="Sık kullandığın yanıtları kaydet ve destek panelinde tek tıkla ekle.">
    <x-slot:actions>
        <button wire:click="startNew" type="button" class="ax-btn ax-btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Yeni Şablon
        </button>
    </x-slot:actions>

    <div class="space-y-5">
        @if(session('admin_templates_success'))
            <div class="ax-flash ax-flash-success" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('admin_templates_success') }}</span>
            </div>
        @endif

        @if($templates->isEmpty())
            <div class="ax-card ax-empty">
                <div class="ax-empty-icon">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="text-base font-bold text-slate-700 dark:text-slate-200">Henüz şablon yok</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">İlk hazır yanıtı oluşturarak başla.</p>
                <button wire:click="startNew" type="button" class="ax-btn ax-btn-primary mt-5">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Yeni Şablon
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($templates as $tpl)
                    <div wire:key="tpl-{{ $tpl->id }}" class="ax-card flex flex-col p-5">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $tpl->title }}</h3>
                                <p class="mt-0.5 text-[11px] text-slate-400 dark:text-slate-500">
                                    @if($tpl->author){{ $tpl->author->name }} • @endif
                                    {{ $tpl->updated_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        <p class="mt-3 line-clamp-4 flex-1 whitespace-pre-wrap text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ $tpl->body }}</p>
                        <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
                            <button wire:click="askDelete({{ $tpl->id }})" type="button" class="ax-btn ax-btn-sm ax-btn-danger" title="Sil">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
                                Sil
                            </button>
                            <button wire:click="edit({{ $tpl->id }})" type="button" class="ax-btn ax-btn-sm ax-btn-secondary">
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
<x-admin-modal wire="showFormModal" maxWidth="lg" :title="$editingId ? 'Şablonu Düzenle' : 'Yeni Şablon'" subtitle="Markdown kullanmadan düz metin olarak yaz, satır sonları korunur.">
    <div class="space-y-4">
        <div>
            <label class="ax-label">Başlık</label>
            <input wire:model="title" type="text" placeholder="ör. Şifre sıfırlama yardımı" class="ax-input">
            @error('title')<p class="ax-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="ax-label">İçerik</label>
            <textarea wire:model="body" rows="10" placeholder="Yanıt metnini yazın..." class="ax-textarea"></textarea>
            @error('body')<p class="ax-error">{{ $message }}</p>@enderror
            <p class="ax-help">Bu metin destek panelinden tek tıkla yanıt alanına eklenecek.</p>
        </div>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="save" type="button" class="ax-btn ax-btn-primary">
            {{ $editingId ? 'Güncelle' : 'Kaydet' }}
        </button>
    </x-slot:footer>
</x-admin-modal>

{{-- Delete Confirmation Modal --}}
<x-admin-modal wire="showConfirmDelete" maxWidth="sm">
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
        </div>
        <h3 class="mt-4 text-lg font-black text-slate-900 dark:text-slate-50">Şablonu sil?</h3>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Bu işlem geri alınamaz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="ax-btn ax-btn-secondary">İptal</button>
        <button wire:click="confirmDelete" type="button" class="ax-btn ax-btn-danger" style="background: #dc2626; color: #fff; border-color: #dc2626;">
            Evet, Sil
        </button>
    </x-slot:footer>
</x-admin-modal>
</div>
