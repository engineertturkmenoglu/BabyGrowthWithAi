<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full dark">
    <head>
        <meta charset="utf-8">
        <script>
            // Default: dark. Only flip to light when user explicitly chose it.
            // Re-applied on every Livewire SPA navigation, otherwise the
            // server-rendered <html> classlist would drop the dark class.
            (function () {
                function applyTheme() {
                    try {
                        var dark = localStorage.getItem('darkMode') !== 'false';
                        document.documentElement.classList.toggle('dark', dark);
                    } catch (e) {
                        document.documentElement.classList.add('dark');
                    }
                }
                applyTheme();
                document.addEventListener('livewire:navigated', applyTheme);
                document.addEventListener('livewire:navigate', applyTheme);
            })();
        </script>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Baby Sleep AI Coach') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body class="h-full font-sans antialiased bg-stone-50 dark:bg-stone-900" x-data="{ sidebarOpen: false }">
        <div class="min-h-full">
            <!-- Mobile sidebar overlay -->
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-40 bg-stone-900/50 lg:hidden" @click="sidebarOpen = false">
            </div>

            <!-- Sidebar -->
            <aside x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                   class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-stone-800/80 border-r border-stone-200/90 dark:border-stone-700/75 transition-transform duration-300 ease-in-out lg:translate-x-0"
                   style="display:flex;flex-direction:column;">

                <!-- Logo -->
                <div style="flex-shrink:0;" class="flex items-center gap-3 h-14 px-5 border-b border-stone-200/90 dark:border-stone-700/75">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-700 text-white shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base font-bold text-slate-900 dark:text-stone-50 leading-tight">BabyGrowthWithAi</h1>
                        <p class="text-xs text-slate-500 dark:text-stone-400 leading-tight">AI Child Development Coach</p>
                    </div>
                </div>

                <!-- Baby Selector -->
                @auth
                <div style="flex-shrink:0;" class="px-3 py-2 border-b border-stone-200/90 dark:border-stone-700/75">
                    <livewire:baby.baby-selector />
                </div>
                @endauth

                <!-- Navigation - sadece Dashboard (modüller dashboard'da) -->
                <nav style="flex:1;min-height:0;overflow-y:auto;" class="px-3 py-3 space-y-0.5">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white' : 'text-slate-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700/55' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        {{ __('messages.dashboard') }}
                    </a>
                </nav>

                <!-- Upgrade Banner - compact -->
                @auth
                @unless(auth()->user()->isPremium())
                <div style="flex-shrink:0;" class="px-3 pb-2">
                    <a href="{{ route('pricing') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-800/80 text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600 dark:text-slate-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456z" /></svg>
                        <div>
                            <p class="text-xs font-semibold">{{ __('messages.upgrade_premium') }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Sınırsız AI Koç</p>
                        </div>
                    </a>
                </div>
                @endunless
                @endauth

                <!-- User Info - compact -->
                @auth
                <div style="flex-shrink:0;" class="flex items-center gap-3 px-4 py-3 border-t border-stone-200/90 dark:border-stone-700/75">
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-900 dark:text-stone-50 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-stone-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-1.5 text-slate-400 dark:text-stone-500 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors" title="{{ __('messages.logout') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                        </button>
                    </form>
                </div>
                @endauth
            </aside>

            <!-- Main content -->
            <div class="lg:pl-64">
                <!-- Top bar -->
                <header class="sticky top-0 z-30 flex items-center gap-4 h-16 px-4 sm:px-6 bg-white/80 dark:bg-stone-800/90 backdrop-blur-sm border-b border-stone-200/90 dark:border-stone-700/75">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 text-slate-500 hover:text-slate-700 dark:text-stone-400 dark:hover:text-stone-100 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    @if (isset($header))
                        <div class="flex-1">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-stone-50">
                                {{ $header }}
                            </h2>
                        </div>
                    @else
                        <div class="flex-1"></div>
                    @endif

                    <!-- Language Switcher -->
                    <div class="flex items-center gap-2">
                        <a href="?lang=tr" class="px-2 py-1 text-xs font-medium rounded {{ app()->getLocale() === 'tr' ? 'bg-slate-200 dark:bg-slate-600 text-slate-900 dark:text-white' : 'text-slate-500 dark:text-stone-400 hover:text-gray-700 dark:hover:text-gray-300' }}">TR</a>
                        <a href="?lang=en" class="px-2 py-1 text-xs font-medium rounded {{ app()->getLocale() === 'en' ? 'bg-slate-200 dark:bg-slate-600 text-slate-900 dark:text-white' : 'text-slate-500 dark:text-stone-400 hover:text-gray-700 dark:hover:text-gray-300' }}">EN</a>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button @click="$store.darkMode.toggle()" class="p-2 text-slate-500 hover:text-slate-700 dark:text-stone-400 dark:hover:text-stone-100 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55">
                        <svg x-show="!$store.darkMode.on" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                        <svg x-show="$store.darkMode.on" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                        </svg>
                    </button>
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
                <main class="p-4 sm:p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @livewireScripts

        <script>
            // Dark mode store for Alpine.js
            document.addEventListener('alpine:init', () => {
                Alpine.store('darkMode', {
                    // Default ON. Only OFF when explicitly stored as 'false'.
                    on: localStorage.getItem('darkMode') !== 'false',
                    toggle() {
                        this.on = !this.on;
                        localStorage.setItem('darkMode', this.on);
                        this.apply();
                    },
                    apply() {
                        document.documentElement.classList.toggle('dark', this.on);
                    },
                });
                Alpine.store('darkMode').apply();
            });
        </script>
    </body>
</html>
