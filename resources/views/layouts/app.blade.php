<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Baby Sleep AI Coach') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300..800&family=Playfair+Display:ital,wght@0,400..900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL@24,400,0&display=swap" rel="stylesheet">
        @stack('styles')

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
        <style>
            .sidebar-desktop-label { color: #1f2937 !important; }
            .dark .sidebar-desktop-label { color: #f3f4f6 !important; }
        </style>
    </head>
    <body class="h-full font-sans antialiased bg-stone-50 dark:bg-gray-950 overflow-x-hidden" x-data="{ sidebarOpen: false }">
        <div class="min-h-full">
            <!-- Mobile sidebar overlay -->
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-40 bg-gray-900/80 lg:hidden" @click="sidebarOpen = false">
            </div>

            <!-- Sidebar: geniş mobil, dar aside desktop -->
            <aside x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                   class="fixed inset-y-0 left-0 z-50 w-64 lg:w-20 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 transition-all duration-300 ease-in-out lg:translate-x-0 overflow-y-auto lg:overflow-x-visible"
                   style="display:flex;flex-direction:column;">

                <!-- Logo -->
                <div style="flex-shrink:0;" class="flex items-center gap-3 h-14 px-4 lg:px-1 lg:justify-center border-b border-gray-200 dark:border-gray-800">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 lg:flex-col lg:gap-1 lg:w-full lg:justify-center lg:min-w-0">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-700 text-white shrink-0 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                            </svg>
                        </div>
                        <span class="max-lg:hidden block w-full text-center text-sm font-medium shrink-0 sidebar-desktop-label">Ana</span>
                        <div class="flex-1 min-w-0 lg:hidden">
                            <h1 class="text-sm font-bold text-gray-900 dark:text-white truncate">BabyGrowthWithAi</h1>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">AI Coach</p>
                        </div>
                    </a>
                </div>

                <!-- Baby Selector -->
                @auth
                <div style="flex-shrink:0;" class="px-3 lg:px-2 py-2 border-b border-gray-200 dark:border-gray-800">
                    <livewire:baby.baby-selector />
                </div>
                @endauth

                <!-- Navigation -->
                <nav style="flex:1;min-height:0;overflow-y:auto;" class="px-3 lg:px-1 py-3 space-y-0.5">
                    <a href="{{ route('dashboard') }}" title="{{ __('messages.dashboard') }}"
                       class="flex items-center gap-3 lg:flex-col lg:gap-1 lg:py-2 lg:rounded-lg lg:w-full lg:min-w-0 px-3 py-2 lg:px-0 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span class="max-lg:hidden block w-full text-center text-sm shrink-0 sidebar-desktop-label {{ request()->routeIs('dashboard') ? '!text-slate-900 dark:!text-white' : '' }}">{{ app()->getLocale() === 'tr' ? 'Ana' : 'Home' }}</span>
                        <span class="lg:hidden">{{ __('messages.dashboard') }}</span>
                    </a>
                </nav>

                <!-- Upgrade Banner -->
                @auth
                @unless(auth()->user()->isPremium())
                <div style="flex-shrink:0;" class="px-3 lg:px-2 pb-2">
                    <a href="{{ route('pricing') }}" title="{{ __('messages.upgrade_premium') }}" class="flex items-center gap-3 lg:flex-col lg:gap-1 lg:py-2 lg:rounded-lg lg:justify-center px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-800/80 text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                        <div class="lg:hidden">
                            <p class="text-xs font-semibold">{{ __('messages.upgrade_premium') }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Sınırsız AI Koç</p>
                        </div>
                    </a>
                </div>
                @endunless
                @endauth

                <!-- User Info -->
                @auth
                <div style="flex-shrink:0;" class="flex items-center gap-3 lg:flex-col lg:gap-1 lg:py-3 px-4 lg:px-2 py-3 border-t border-gray-200 dark:border-gray-800">
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold shrink-0">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0 lg:hidden">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors" title="{{ __('messages.logout') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                        </button>
                    </form>
                </div>
                @endauth
            </aside>

	            <!-- Main content -->
	            <div class="lg:pl-20">
	                <!-- Top bar (desktop only) -->
	                <header class="sticky top-0 z-30 hidden lg:flex items-center gap-4 h-14 sm:h-16 px-4 sm:px-6 bg-white/80 dark:bg-gray-900/80 backdrop-blur-sm border-b border-gray-200 dark:border-gray-800 safe-area-top">
	                    @if (isset($header))
	                        <div class="flex-1 min-w-0 overflow-hidden">
	                            <div class="text-lg font-semibold text-gray-900 dark:text-white">
	                                {{ $header }}
	                            </div>
	                        </div>
	                    @else
	                        <div class="flex-1"></div>
	                    @endif
	                </header>

	                <!-- Flash Messages -->
	                @if (session('success'))
	                    <div class="mx-4 sm:mx-6 mt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
	                        <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950 border border-emerald-200 dark:border-emerald-800">
	                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
	                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
	                            </svg>
	                            <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">{{ session('success') }}</p>
	                        </div>
	                    </div>
	                @endif

	                <!-- Page Content -->
	                <main class="p-4 sm:p-6 pb-24 safe-area-top safe-area-bottom max-w-full overflow-x-hidden">
	                    {{ $slot }}
	                </main>
	            </div>
	        </div>

        <!-- Floating Action Buttons -->
        @auth
        @php
            $fabBaby = null;
            $fabBabyId = session('selected_baby_id');
            if ($fabBabyId) $fabBaby = auth()->user()->babies()->find($fabBabyId);
            if (!$fabBaby) $fabBaby = auth()->user()->babies()->first();
            $isSleeping = $fabBaby ? $fabBaby->is_currently_sleeping : false;
        @endphp
        @if($fabBaby)
        <div class="fixed z-40 flex flex-col-reverse items-end gap-3 fab-position" x-data="{ open: false }">
            <!-- Sub buttons -->
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4" class="flex flex-col-reverse items-end gap-2" @click.outside="open = false">
                <a href="{{ route('feeding.index') }}" class="flex items-center gap-2 pl-4 pr-3 py-2.5 rounded-full shadow-lg shadow-slate-900/15 text-white text-sm font-medium bg-slate-600 hover:bg-slate-700">
                    <span>Beslenme</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                </a>
                <a href="{{ route('diaper.index') }}" class="flex items-center gap-2 pl-4 pr-3 py-2.5 rounded-full shadow-lg shadow-slate-900/15 text-white text-sm font-medium bg-slate-600 hover:bg-slate-700">
                    <span>Bez</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" /></svg>
                </a>
                <a href="{{ route('sleep.index') }}" class="flex items-center gap-2 pl-4 pr-3 py-2.5 rounded-full shadow-lg shadow-slate-900/15 text-white text-sm font-medium bg-slate-600 hover:bg-slate-700">
                    <span>Uyku Kaydi</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                </a>
            </div>

            <!-- Main FAB -->
            <button @click="open = !open" type="button" class="flex items-center justify-center w-14 h-14 rounded-full shadow-xl shadow-slate-900/20 bg-slate-700 text-white hover:bg-slate-800 transition-all duration-200"
                :class="open ? 'rotate-45' : ''">
                <svg class="w-7 h-7 transition-transform duration-200" :class="open ? 'rotate-45' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            </button>
        </div>
        @endif
        @endauth

        @auth
            <x-bottom-nav />
        @endauth

        @livewireScripts

        <script>
            // Dark mode store for Alpine.js
            document.addEventListener('alpine:init', () => {
                Alpine.store('darkMode', {
                    on: localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches),
                    toggle() {
                        this.on = !this.on;
                        localStorage.setItem('darkMode', this.on);
                        this.apply();
                    },
                    apply() {
                        if (this.on) {
                            document.documentElement.classList.add('dark');
                        } else {
                            document.documentElement.classList.remove('dark');
                        }
                    },
                    init() {
                        this.apply();
                    }
                });
            });
        </script>
    </body>
</html>
