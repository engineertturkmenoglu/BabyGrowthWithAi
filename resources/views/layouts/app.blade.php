<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <script>
            (function () {
                try {
                    var dark = localStorage.getItem('darkMode') === 'true'
                        || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches);
                    document.documentElement.classList.toggle('dark', dark);
                } catch (e) {}
            })();
        </script>
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Mobile / PWA / WebView native feel --}}
        <meta name="theme-color" content="#f5f3ff" media="(prefers-color-scheme: light)">
        <meta name="theme-color" content="#06030e" media="(prefers-color-scheme: dark)">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="BabyGrowthWithAi">
        <meta name="format-detection" content="telephone=no">
        <meta name="msapplication-tap-highlight" content="no">

        <title>{{ config('app.name', 'Baby Sleep AI Coach') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300..800&family=Playfair+Display:ital,wght@0,400..900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL@24,400,0&display=swap" rel="stylesheet">
        @stack('styles')

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
        {{-- Destek Merkezi & ax-* bileşen stilleri (kart / form / rozet tasarımı) --}}
        <x-ax-styles />
    </head>
    <body class="app-mesh h-full font-sans antialiased text-slate-900 dark:text-white overflow-x-hidden" x-data="{ sidebarOpen: false }">
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="animate-pulse-glow absolute -right-32 -top-20 h-[500px] w-[500px] rounded-full bg-violet-500/25 blur-[100px] dark:bg-violet-600/20"></div>
            <div class="animate-pulse-glow absolute -left-24 bottom-0 h-[400px] w-[400px] rounded-full bg-cyan-400/20 blur-[90px] dark:bg-cyan-700/15" style="animation-delay:1s"></div>
            <div class="animate-pulse-glow absolute bottom-1/4 right-1/4 h-[300px] w-[300px] rounded-full bg-fuchsia-400/15 blur-[80px] dark:bg-fuchsia-700/10" style="animation-delay:2s"></div>
        </div>
        @auth
        @php
            $sidebarBaby = null;
            $sbId = session('selected_baby_id');
            if ($sbId) {
                $sidebarBaby = auth()->user()->babies()->find($sbId);
            }
            if (!$sidebarBaby) {
                $sidebarBaby = auth()->user()->babies()->first();
            }
        @endphp
        @endauth

        <div class="relative z-10 min-h-full">
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-40 bg-stone-900/50 dark:bg-stone-950/70 lg:hidden" @click="sidebarOpen = false">
            </div>

            <aside x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                   class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-white/35 bg-white/80 backdrop-blur-xl transition-transform duration-300 ease-in-out dark:border-white/10 dark:bg-[#0a0418]/85 lg:translate-x-0 overflow-y-auto">

                <div class="flex h-14 shrink-0 items-center gap-2 border-b border-stone-200 px-3 dark:border-stone-700/80">
                    <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" @click="sidebarOpen = false" class="flex min-w-0 flex-1 items-center gap-2.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-indigo-700 text-white shadow-md shadow-violet-500/30 ring-1 ring-white/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h1 class="truncate text-sm font-bold text-slate-900 dark:text-stone-50">BabyGrowthWithAi</h1>
                            <p class="truncate text-xs font-medium text-slate-600 dark:text-stone-300">AI Coach</p>
                        </div>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="rounded-lg p-2 text-slate-500 hover:bg-stone-100 dark:text-stone-400 dark:hover:bg-stone-700/50 lg:hidden" aria-label="{{ __('messages.close') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                @guest
                <nav class="min-h-0 flex-1 space-y-0.5 overflow-y-auto px-2 py-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-stone-100 dark:text-stone-200 dark:hover:bg-stone-700/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                        {{ __('messages.home') }}
                    </a>
                    <a href="{{ route('pricing') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('pricing') ? 'bg-stone-200/90 text-slate-900 dark:bg-stone-700/90 dark:text-white' : 'text-slate-700 hover:bg-stone-100 dark:text-stone-200 dark:hover:bg-stone-700/50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 15h19.5M10.5 3.75H8.25c-.621 0-1.125.504-1.125 1.125v2.25c0 .621.504 1.125 1.125 1.125h2.25c.621 0 1.125-.504 1.125-1.125v-2.25c0-.621-.504-1.125-1.125-1.125z" /></svg>
                        {{ __('messages.pricing') }}
                    </a>
                    <a href="{{ route('login') }}" class="mt-4 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-stone-100 dark:text-stone-200 dark:hover:bg-stone-700/50">
                        {{ __('messages.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="flex items-center gap-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-3 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/25 hover:from-violet-500 hover:to-indigo-500">
                        {{ __('messages.register') }}
                    </a>
                </nav>
                @endguest

                @auth
                <div class="shrink-0 border-b border-stone-200 px-3 py-2 dark:border-stone-700/80">
                    <livewire:baby.baby-selector />
                </div>

                <nav class="min-h-0 flex-1 space-y-0.5 overflow-y-auto px-2 py-3">
                    <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" title="{{ __('messages.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-stone-200/90 text-slate-900 dark:bg-stone-700/90 dark:text-white' : 'text-slate-700 hover:bg-stone-100 dark:text-stone-200 dark:hover:bg-stone-700/50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        {{ __('messages.dashboard') }}
                    </a>
                    <a href="{{ route('notifications.index') }}" @click="sidebarOpen = false"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('notifications.index') ? 'bg-stone-200/90 text-slate-900 dark:bg-stone-700/90 dark:text-white' : 'text-slate-700 hover:bg-stone-100 dark:text-stone-200 dark:hover:bg-stone-700/50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        <span class="min-w-0 flex-1">{{ __('messages.notifications') }}</span>
                        @if(($unreadNotificationCount ?? 0) > 0)
                            <span class="inline-flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-red-600 px-1.5 text-[10px] font-bold tabular-nums leading-none text-white shadow-sm ring-2 ring-white dark:ring-stone-800" aria-label="{{ __('messages.unread_notifications', ['count' => $unreadNotificationCount]) }}">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile') }}" @click="sidebarOpen = false"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('profile') ? 'bg-stone-200/90 text-slate-900 dark:bg-stone-700/90 dark:text-white' : 'text-slate-700 hover:bg-stone-100 dark:text-stone-200 dark:hover:bg-stone-700/50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ __('messages.profile_settings') }}
                    </a>

                    <a href="{{ route('support.index') }}" @click="sidebarOpen = false"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('support.index') ? 'bg-stone-200/90 text-slate-900 dark:bg-stone-700/90 dark:text-white' : 'text-slate-700 hover:bg-stone-100 dark:text-stone-200 dark:hover:bg-stone-700/50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                        </svg>
                        {{ __('messages.support_center') }}
                    </a>

                    @if(auth()->user()->isAdmin())
                    <div class="mt-2 border-t border-violet-100 pt-2 dark:border-violet-900/30">
                    <p class="mb-1 px-3 text-[10px] font-semibold uppercase tracking-wider text-violet-500 dark:text-violet-400">Admin</p>
                    <a href="{{ route('admin.dashboard') }}" @click="sidebarOpen = false"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-violet-100 text-violet-900 dark:bg-violet-900/40 dark:text-violet-100' : 'text-violet-700 hover:bg-violet-50 dark:text-violet-300 dark:hover:bg-violet-900/20' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h12A2.25 2.25 0 0020.25 14.25V3M3.75 21h16.5M16.5 3.75h.008v.008H16.5V3.75zm-4.5 0h.008v.008H12V3.75zm-4.5 0h.008v.008H7.5V3.75z" />
                        </svg>
                        <span class="flex-1">{{ __('messages.admin_panel') }}</span>
                    </a>
                    <a href="{{ route('admin.support.index') }}" @click="sidebarOpen = false"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('admin.support.*') ? 'bg-violet-100 text-violet-900 dark:bg-violet-900/40 dark:text-violet-100' : 'text-violet-700 hover:bg-violet-50 dark:text-violet-300 dark:hover:bg-violet-900/20' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                        </svg>
                        <span class="flex-1">{{ __('messages.admin_tickets') }}</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" @click="sidebarOpen = false"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-violet-100 text-violet-900 dark:bg-violet-900/40 dark:text-violet-100' : 'text-violet-700 hover:bg-violet-50 dark:text-violet-300 dark:hover:bg-violet-900/20' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                        <span class="flex-1">{{ __('messages.admin_users') }}</span>
                    </a>
                    <a href="{{ route('admin.templates.index') }}" @click="sidebarOpen = false"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('admin.templates.*') ? 'bg-violet-100 text-violet-900 dark:bg-violet-900/40 dark:text-violet-100' : 'text-violet-700 hover:bg-violet-50 dark:text-violet-300 dark:hover:bg-violet-900/20' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span class="flex-1">{{ __('messages.admin_templates') }}</span>
                    </a>
                    </div>
                    @endif

                    @if($sidebarBaby)
                    <div class="mt-4 border-t border-stone-200 pt-3 dark:border-stone-700/80">
                        <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-500">{{ __('messages.quick_log') }}</p>
                        <a href="{{ route('feeding.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-700/50">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-stone-200/80 dark:bg-stone-700/80">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            </span>
                            {{ __('messages.feeding') }}
                        </a>
                        <a href="{{ route('diaper.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-700/50">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-stone-200/80 dark:bg-stone-700/80">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                            </span>
                            {{ __('messages.diaper') }}
                        </a>
                        <a href="{{ route('sleep.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-700/50">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-stone-200/80 dark:bg-stone-700/80">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                            </span>
                            {{ __('messages.sleep_log') }}
                        </a>
                    </div>
                    @endif
                </nav>

                @unless(auth()->user()->isPremium())
                <div class="shrink-0 px-2 pb-2">
                    <a href="{{ route('pricing') }}" @click="sidebarOpen = false" class="flex items-center gap-2 rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition-colors hover:bg-stone-100 dark:border-stone-600 dark:bg-stone-700/40 dark:text-stone-100 dark:hover:bg-stone-700/70">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-slate-600 dark:text-stone-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                        <span class="leading-tight">{{ __('messages.upgrade_premium') }}</span>
                    </a>
                </div>
                @endunless

                <div class="mt-auto shrink-0 space-y-2 border-t border-stone-200 p-3 dark:border-stone-700/80">
                    <button type="button" @click="$store.darkMode.toggle()" class="flex w-full items-center gap-2 rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 text-left text-xs font-medium text-slate-700 transition-colors hover:bg-stone-100 dark:border-stone-600 dark:bg-stone-700/30 dark:text-stone-200 dark:hover:bg-stone-700/60">
                        <svg x-show="!$store.darkMode.on" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                        <svg x-show="$store.darkMode.on" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                        <span x-text="$store.darkMode.on ? '{{ __('messages.light_theme') }}' : '{{ __('messages.dark_theme') }}'"></span>
                    </button>
                    <div class="flex items-center gap-2">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-stone-200 text-xs font-semibold text-slate-700 dark:bg-stone-600 dark:text-stone-100">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-medium text-slate-900 dark:text-stone-100">{{ auth()->user()->name }}</p>
                            <p class="truncate text-[10px] text-slate-500 dark:text-stone-400">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg p-2 text-slate-400 transition-colors hover:bg-stone-100 hover:text-slate-600 dark:hover:bg-stone-700 dark:hover:text-stone-200" title="{{ __('messages.logout') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endauth
            </aside>

            <div class="lg:pl-64">
                <header class="sticky top-0 z-30 border-b border-white/35 bg-white/80 backdrop-blur-xl dark:border-white/10 dark:bg-[#07030f]/80" style="padding-top: env(safe-area-inset-top);">
                    <div class="flex h-12 items-center gap-2 px-3 sm:h-16 sm:gap-3 sm:px-6">
                        <button type="button" @click="sidebarOpen = true" class="touch-target -ml-1 flex items-center justify-center rounded-xl text-slate-600 active:bg-stone-200/70 dark:text-stone-300 dark:active:bg-stone-700/60 lg:hidden" aria-label="{{ __('messages.menu') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>
                        @if (isset($header))
                            <div class="min-w-0 flex-1">
                                <h2 class="truncate text-[15px] font-semibold tracking-tight text-slate-900 dark:text-stone-50 sm:text-lg">{{ $header }}</h2>
                            </div>
                        @else
                            <div class="flex-1"></div>
                        @endif
                        @auth
                            <a href="{{ route('notifications.index') }}" class="touch-target relative flex items-center justify-center rounded-xl text-slate-600 active:bg-stone-200/70 dark:text-stone-300 dark:active:bg-stone-700/60 lg:hidden" aria-label="{{ __('messages.notifications') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                </svg>
                                @if(($unreadNotificationCount ?? 0) > 0)
                                    <span class="absolute right-1.5 top-1.5 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[9px] font-bold tabular-nums leading-none text-white ring-2 ring-white dark:ring-[#07030f]">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                                @endif
                            </a>
                        @endauth
                    </div>
                </header>

                @if (session('success'))
                    <div class="mx-3 mt-3 sm:mx-6 sm:mt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-3 sm:p-4 dark:border-emerald-800/60 dark:bg-emerald-950/40">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <main class="app-page max-w-full overflow-x-hidden px-3 pb-6 pt-3 sm:px-6 sm:pt-6 @auth has-mobile-tab-bar @endauth">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @auth
        {{-- Mobile bottom tab bar (hidden on lg+) --}}
        <nav class="mobile-tab-bar lg:hidden" aria-label="{{ __('messages.menu') }}">
            <a href="{{ route('dashboard') }}" wire:navigate class="mobile-tab {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                <span class="mobile-tab-label">{{ __('messages.tab_home') }}</span>
            </a>
            <a href="{{ route('sleep.index') }}" wire:navigate class="mobile-tab {{ request()->routeIs('sleep.*') ? 'is-active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                <span class="mobile-tab-label">{{ __('messages.tab_sleep') }}</span>
            </a>
            <a href="{{ route('ai-coach.index') }}" wire:navigate class="mobile-tab mobile-tab-center {{ request()->routeIs('ai-coach.*') ? 'is-active' : '' }}">
                <span class="mobile-tab-cta">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18 7.5v3M19.5 9h-3M18 13.5v3M19.5 15h-3"/></svg>
                </span>
                <span class="mobile-tab-label">{{ __('messages.tab_coach') }}</span>
            </a>
            <a href="{{ route('feeding.index') }}" wire:navigate class="mobile-tab {{ request()->routeIs('feeding.*') ? 'is-active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span class="mobile-tab-label">{{ __('messages.tab_feeding') }}</span>
            </a>
            <a href="{{ route('profile') }}" wire:navigate class="mobile-tab {{ request()->routeIs('profile') ? 'is-active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                <span class="mobile-tab-label">{{ __('messages.tab_profile') }}</span>
            </a>
        </nav>
        @endauth

        @livewireScripts

        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.store('darkMode', {
                    on: localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches),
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
