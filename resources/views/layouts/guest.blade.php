<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'BabyGrowthWithAi') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="guest-mesh min-h-screen font-sans text-slate-900 antialiased dark:text-white">

        {{-- Animated blobs --}}
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="animate-pulse-glow absolute -left-24 -top-24 h-[420px] w-[420px] rounded-full bg-violet-500/45 blur-[90px]"></div>
            <div class="animate-pulse-glow absolute -right-16 top-1/3 h-[380px] w-[380px] rounded-full bg-fuchsia-500/35 blur-[80px]" style="animation-delay:.7s"></div>
            <div class="animate-pulse-glow absolute bottom-0 left-1/2 h-[320px] w-[600px] -translate-x-1/2 rounded-full bg-cyan-400/25 blur-[80px]" style="animation-delay:1.4s"></div>
        </div>

        <div class="relative z-10 flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6">

            {{-- Brand --}}
            <a href="{{ route('home') }}" class="group mb-8 flex items-center gap-3 rounded-2xl px-2 py-1 transition hover:scale-[1.02]">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 to-indigo-700 text-white shadow-xl shadow-violet-600/35 ring-1 ring-white/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">BabyGrowthWithAi</h1>
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400">AI Child Development Coach</p>
                </div>
            </a>

            {{-- Card --}}
            <div class="glass-panel w-full max-w-md overflow-hidden rounded-3xl px-7 py-8 sm:px-8">
                {{ $slot }}
            </div>

            <p class="mt-8 text-center text-xs text-slate-500 dark:text-slate-500">&copy; {{ date('Y') }} BabyGrowthWithAi</p>
        </div>
    </body>
</html>
