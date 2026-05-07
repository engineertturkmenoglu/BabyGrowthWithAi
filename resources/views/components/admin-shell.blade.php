@props(['title' => null, 'subtitle' => null])

<x-ax-styles />

<div class="ax">
    @if($title)
        <div class="ax-hero mb-5 sm:mb-6">
            <div class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-bold text-white/90 backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                        Admin
                    </div>
                    <h1 class="text-2xl font-black tracking-tight sm:text-3xl">{{ $title }}</h1>
                    @if($subtitle)
                        <p class="mt-2 max-w-2xl text-sm text-white/70">{{ $subtitle }}</p>
                    @endif
                </div>
                @isset($actions)
                    <div class="flex flex-wrap gap-2">{{ $actions }}</div>
                @endisset
            </div>
        </div>
    @endif

    {{ $slot }}
</div>
