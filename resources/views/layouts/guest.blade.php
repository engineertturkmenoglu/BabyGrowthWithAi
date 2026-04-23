<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Baby Sleep AI Coach') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="guest-mesh font-sans text-slate-900 antialiased dark:text-stone-100 min-h-screen">
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full bg-violet-400/20 blur-3xl dark:bg-violet-600/20"></div>
            <div class="absolute -right-20 top-1/3 h-80 w-80 rounded-full bg-rose-300/30 blur-3xl dark:bg-rose-900/25"></div>
            <div class="absolute bottom-0 left-1/2 h-64 w-64 -translate-x-1/2 rounded-full bg-cyan-200/20 blur-3xl dark:bg-cyan-900/20"></div>
        </div>
        <div class="relative z-10 flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6 sm:py-0">
            <div class="mb-8 sm:mb-6">
                <a href="/" class="group flex items-center gap-3 rounded-2xl px-2 py-1 transition-transform hover:scale-[1.02]">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-700 to-slate-900 text-white shadow-lg shadow-slate-900/20 ring-1 ring-white/20 transition group-hover:shadow-xl dark:from-slate-500 dark:to-slate-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-tight text-slate-900 dark:text-stone-50">BabyGrowthWithAi</h1>
                        <p class="text-xs font-medium text-slate-600/90 dark:text-stone-400">AI Child Development Coach</p>
                    </div>
                </a>
            </div>

            <div class="glass-panel w-full max-w-md overflow-hidden rounded-2xl px-6 py-8 sm:px-8 sm:py-8">
                {{ $slot }}
            </div>
            <p class="mt-8 text-center text-xs text-slate-500/90 dark:text-stone-500">&copy; {{ date('Y') }} BabyGrowthWithAi</p>
        </div>
    </body>
</html>
