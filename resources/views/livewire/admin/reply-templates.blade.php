<div class="space-y-6 pb-10">
    @if(session('admin_templates_success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-200" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
            {{ session('admin_templates_success') }}
        </div>
    @endif

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-stone-700 dark:bg-stone-800/80">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">Admin</p>
                <h2 class="mt-0.5 text-2xl font-black text-slate-900 dark:text-white">Hazır Yanıt Şablonları</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-stone-400">Sık kullandığın yanıtları kaydet, destek ekranında tek tıkla ekle.</p>
            </div>
            @if($editingId)
                <button wire:click="startNew" type="button"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 shadow-sm transition hover:bg-slate-50 dark:border-stone-600 dark:bg-stone-800 dark:text-stone-300">
                    İptal / Yeni
                </button>
            @endif
        </div>
    </section>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_420px]">
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-stone-700 dark:bg-stone-800/80">
            <div class="border-b border-slate-200/80 bg-slate-50/80 px-5 py-4 dark:border-stone-700/70 dark:bg-stone-900/35">
                <h3 class="text-sm font-black text-slate-900 dark:text-white">Mevcut Şablonlar ({{ $templates->count() }})</h3>
            </div>
            @if($templates->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <p class="text-sm font-bold text-slate-700 dark:text-stone-200">Şablon yok</p>
                    <p class="mt-1 text-xs text-slate-400 dark:text-stone-500">Sağdaki formdan ilk şablonu oluştur.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100 dark:divide-stone-700/60">
                    @foreach($templates as $tpl)
                        <div wire:key="tpl-{{ $tpl->id }}" class="flex items-start gap-3 px-5 py-4">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-slate-800 dark:text-stone-100">{{ $tpl->title }}</p>
                                <p class="mt-1 line-clamp-2 text-xs text-slate-500 dark:text-stone-400">{{ $tpl->body }}</p>
                                <p class="mt-1 text-[10px] text-slate-400 dark:text-stone-500">
                                    @if($tpl->author){{ $tpl->author->name }} • @endif
                                    {{ $tpl->updated_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-1.5">
                                <button wire:click="edit({{ $tpl->id }})" type="button"
                                        class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50 dark:border-stone-600 dark:bg-stone-800 dark:text-stone-300">
                                    Düzenle
                                </button>
                                <button x-data
                                        @click="if (confirm('Bu şablonu silmek istediğinize emin misiniz?')) $wire.delete({{ $tpl->id }})"
                                        type="button"
                                        class="rounded-lg border border-red-200 bg-red-50 px-2 py-1.5 text-red-600 transition hover:bg-red-100 dark:border-red-800/60 dark:bg-red-900/30 dark:text-red-300" title="Sil">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-stone-700 dark:bg-stone-800/80">
            <div class="border-b border-slate-200/80 bg-slate-50/80 px-5 py-4 dark:border-stone-700/70 dark:bg-stone-900/35">
                <h3 class="text-sm font-black text-slate-900 dark:text-white">{{ $editingId ? 'Şablonu Düzenle' : 'Yeni Şablon' }}</h3>
            </div>
            <div class="space-y-4 p-5">
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-600 dark:text-stone-300">Başlık</label>
                    <input wire:model="title" type="text" placeholder="ör. Şifre sıfırlama yardımı"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white">
                    @error('title')<p class="mt-1 text-[11px] font-semibold text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-600 dark:text-stone-300">İçerik</label>
                    <textarea wire:model="body" rows="10" placeholder="Yanıt metnini yazın. Bu metin destek panelinden tek tıkla yanıt alanına eklenecek."
                              class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 dark:border-stone-600 dark:bg-stone-700/50 dark:text-white"></textarea>
                    @error('body')<p class="mt-1 text-[11px] font-semibold text-red-500">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end">
                    <button wire:click="save" type="button"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 px-5 py-2.5 text-sm font-bold text-white shadow-md transition hover:from-amber-400 hover:to-orange-400">
                        {{ $editingId ? 'Güncelle' : 'Kaydet' }}
                    </button>
                </div>
            </div>
        </section>
    </div>
</div>
