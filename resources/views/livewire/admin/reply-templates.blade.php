<div>
<x-admin-shell title="{{ __('messages.admin_tpl_title') }}" subtitle="{{ __('messages.admin_tpl_subtitle') }}">
    <x-slot:actions>
        <button wire:click="startNew" type="button"
                class="group relative inline-flex items-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-amber-500/40 transition hover:shadow-amber-500/60">
            <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-700 group-hover:translate-x-full"></span>
            <svg class="relative h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            <span class="relative">{{ __('messages.admin_tpl_btn_new') }}</span>
        </button>
    </x-slot:actions>

    <div class="space-y-6">

        @if(session('admin_templates_success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-gradient-to-r from-emerald-50 to-teal-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-sm dark:border-emerald-900/40 dark:from-emerald-500/10 dark:to-teal-500/10 dark:text-emerald-300">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('admin_templates_success') }}</span>
            </div>
        @endif

        @if($templates->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 via-orange-500 to-amber-600 text-white shadow-xl shadow-amber-500/40">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="mt-4 text-base font-bold text-slate-700 dark:text-slate-200">{{ __('messages.admin_tpl_no_templates') }}</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('messages.admin_tpl_no_templates_hint') }}</p>
                <button wire:click="startNew" type="button"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-amber-500/40 transition hover:shadow-amber-500/60">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    {{ __('messages.admin_tpl_btn_new') }}
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($templates as $i => $tpl)
                    @php
                        $palette = ['from-amber-500 via-orange-500 to-amber-600', 'from-violet-500 via-purple-500 to-indigo-600', 'from-emerald-500 via-teal-500 to-green-600', 'from-sky-500 via-cyan-500 to-blue-600', 'from-rose-500 via-pink-500 to-red-600', 'from-fuchsia-500 via-purple-500 to-violet-600'];
                        $glowPalette = ['shadow-amber-500/40', 'shadow-violet-500/40', 'shadow-emerald-500/40', 'shadow-sky-500/40', 'shadow-rose-500/40', 'shadow-fuchsia-500/40'];
                        $cardGrad = $palette[$i % count($palette)];
                        $cardGlow = $glowPalette[$i % count($glowPalette)];
                    @endphp
                    <div wire:key="tpl-{{ $tpl->id }}"
                         class="group relative flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $cardGrad }}"></div>
                        <div class="pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full bg-gradient-to-br {{ $cardGrad }} opacity-10 blur-2xl transition group-hover:opacity-20"></div>

                        <div class="relative flex items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $cardGrad }} text-white shadow-md {{ $cardGlow }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $tpl->title }}</h3>
                                <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                    @if($tpl->author){{ $tpl->author->name }} &middot; @endif
                                    {{ $tpl->updated_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        <p class="relative mt-4 line-clamp-4 flex-1 whitespace-pre-wrap text-xs leading-6 text-slate-600 dark:text-slate-300">{{ $tpl->body }}</p>

                        <div class="relative mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-4 dark:border-slate-800">
                            <button wire:click="askDelete({{ $tpl->id }})" type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/40 dark:bg-rose-500/10 dark:text-rose-400 dark:hover:bg-rose-500/20">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
                                {{ __('messages.admin_tpl_btn_delete') }}
                            </button>
                            <button wire:click="edit({{ $tpl->id }})" type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-violet-600 to-indigo-600 px-3 py-1.5 text-xs font-bold text-white shadow-md shadow-violet-500/30 transition hover:shadow-lg hover:shadow-violet-500/50">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                {{ __('messages.admin_tpl_btn_edit') }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-admin-shell>

{{-- Edit/Create Modal --}}
<x-admin-modal state="showFormModal" maxWidth="lg" :title="$editingId ? __('messages.admin_tpl_modal_edit_title') : __('messages.admin_tpl_modal_new_title')" subtitle="{{ __('messages.admin_tpl_modal_subtitle') }}">
    <div class="space-y-4">
        <div>
            <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-300">{{ __('messages.admin_tpl_label_title') }}</label>
            <input wire:model="title" type="text" placeholder="{{ __('messages.admin_tpl_ph_title') }}"
                   class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            @error('title')<p class="mt-1.5 text-xs font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-300">{{ __('messages.admin_tpl_label_body') }}</label>
            <textarea wire:model="body" rows="10" placeholder="{{ __('messages.admin_tpl_ph_body') }}"
                      class="block w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-900 placeholder:text-slate-400 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"></textarea>
            @error('body')<p class="mt-1.5 text-xs font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
            <p class="mt-1.5 text-[11px] text-slate-500 dark:text-slate-400">{{ __('messages.admin_tpl_body_hint') }}</p>
        </div>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __('messages.admin_tpl_btn_cancel') }}</button>
        <button wire:click="save" type="button" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 via-purple-600 to-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-violet-500/40 transition hover:shadow-lg hover:shadow-violet-500/50">
            {{ $editingId ? __('messages.admin_tpl_btn_update') : __('messages.admin_tpl_btn_save') }}
        </button>
    </x-slot:footer>
</x-admin-modal>

{{-- Delete Confirmation Modal --}}
<x-admin-modal state="showConfirmDelete" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-rose-500 via-red-500 to-red-600 text-white shadow-xl shadow-rose-500/40">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_tpl_confirm_del_title') }}</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ __('messages.admin_tpl_confirm_del_body') }}</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __('messages.admin_tpl_btn_cancel') }}</button>
        <button wire:click="confirmDelete" type="button" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 to-red-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-rose-500/40 transition hover:shadow-lg hover:shadow-rose-500/50">
            {{ __('messages.admin_tpl_btn_yes_delete') }}
        </button>
    </x-slot:footer>
</x-admin-modal>
</div>
