@props(['title' => null, 'subtitle' => null])

@once
    <style>[x-cloak] { display: none !important; }</style>
@endonce

<div>
    @if($title)
        <div class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-6 sm:mb-8 sm:flex-row sm:items-end sm:justify-between sm:pb-8 dark:border-slate-800">
            <div class="min-w-0">
                <div class="mb-2 inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-violet-600 dark:text-violet-400">
                    <span class="h-1 w-1 rounded-full bg-violet-500"></span>
                    Admin
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-[28px] dark:text-slate-50">{{ $title }}</h1>
                @if($subtitle)
                    <p class="mt-1.5 max-w-2xl text-sm text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</div>
