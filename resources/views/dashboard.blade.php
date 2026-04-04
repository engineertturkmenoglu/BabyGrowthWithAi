<!DOCTYPE html>

<html lang="tr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport"/>
<title>{{ config('app.name', 'BabyGrowth') }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'system-ui', 'sans-serif'],
          },
          borderRadius: {
            '2xl': '1rem',
          }
        }
      }
    }
  </script>
<style>
    .bottom-nav-glass {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-top: 1px solid rgb(226 232 240 / 0.9);
    }
    body::-webkit-scrollbar { display: none; }
    body { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
</head>
<body class="bg-stone-50 font-sans text-slate-900 pb-24 antialiased">
<nav class="flex justify-between items-center px-6 py-5 border-b border-slate-200/80 bg-white/70 backdrop-blur-sm">
<div class="flex flex-col gap-0.5">
<span class="text-slate-500 text-sm font-medium">Hoşgeldin Anne,</span>
<h1 class="text-xl font-semibold text-slate-900 tracking-tight">Elif'in Günlüğü</h1>
</div>
<a href="{{ route('notifications.index') }}" class="relative flex w-10 h-10 bg-white rounded-full items-center justify-center border border-slate-200/90 shadow-sm hover:bg-slate-50 transition-colors" title="Bildirimler">
<svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
<span class="absolute top-1.5 right-1.5 block h-2 w-2 rounded-full bg-slate-400 ring-2 ring-white"></span>
</a>
</nav>

<section class="px-6 mb-8 mt-6">
<div class="bg-white border border-slate-200/90 rounded-2xl shadow-sm p-6 relative overflow-hidden">
<div class="flex items-center gap-4">
<div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center ring-1 ring-slate-200/80">
<span class="text-2xl font-semibold text-slate-700">E</span>
</div>
<div>
<h2 class="text-lg font-semibold text-slate-900">Elif Nil</h2>
<p class="text-sm text-slate-500 mt-0.5">4 Ay 12 Günlük</p>
</div>
</div>
<div class="grid grid-cols-3 gap-3 mt-6">
<div class="bg-slate-50 rounded-xl p-3 text-center border border-slate-100">
<p class="text-[10px] text-slate-500 uppercase font-medium tracking-wide">Atak Haftası</p>
<p class="text-slate-800 text-xs font-semibold mt-1">19. Hafta</p>
</div>
<div class="bg-slate-50 rounded-xl p-3 text-center border border-slate-100">
<p class="text-[10px] text-slate-500 uppercase font-medium tracking-wide">Son Aşı</p>
<p class="text-slate-800 text-xs font-semibold mt-1">Verem (BCG)</p>
</div>
<div class="bg-slate-50 rounded-xl p-3 text-center border border-slate-100">
<p class="text-[10px] text-slate-500 uppercase font-medium tracking-wide">Diş Çıkarma</p>
<p class="text-slate-800 text-xs font-semibold mt-1">%20 Tamam</p>
</div>
</div>
</div>
</section>

@php
$modIcon = 'w-12 h-12 rounded-xl mb-2 flex items-center justify-center bg-slate-100 ring-1 ring-slate-200/80';
$modSvg = 'h-6 w-6 text-slate-600';
$card = 'bg-white border border-slate-200/90 rounded-2xl shadow-sm p-4 flex flex-col items-center text-center hover:border-slate-300 hover:shadow transition-all active:scale-[0.98]';
@endphp

<section class="px-6 mb-8">
<h3 class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-4 px-1">Ana Modüller</h3>
<div class="grid grid-cols-3 gap-3">
<a href="{{ route('babies.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">Bebekler</span>
</a>
<a href="{{ route('sleep.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">Uyku</span>
</a>
<a href="{{ route('feeding.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">Beslenme</span>
</a>
<a href="{{ route('diaper.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">Bez Takibi</span>
</a>
<a href="{{ route('growth.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">Büyüme</span>
</a>
<a href="{{ route('health.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">Sağlık</span>
</a>
</div>
</section>

<section class="px-6 mb-8">
<h3 class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-4 px-1">Analiz ve AI</h3>
<div class="grid grid-cols-3 gap-3">
<a href="{{ route('analytics.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">İstatistikler</span>
</a>
<a href="{{ route('insights.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.336-6.364l-.707-.707M6.364 18.636l-.707.707M12 21v-1m6.364-1.636l-.707.707M12 7a5 5 0 015 5 5 5 0 01-5 5 5 5 0 01-5-5 5 5 0 015-5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">AI Analizi</span>
</a>
<a href="{{ route('ai-coach.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">AI Koç</span>
</a>
</div>
</section>

<section class="px-6 mb-8">
<h3 class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-4 px-1">Araçlar</h3>
<div class="grid grid-cols-3 gap-3">
<a href="{{ route('white-noise.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">Beyaz Gürültü</span>
</a>
<a href="{{ route('daily-plan') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">Günlük Plan</span>
</a>
<a href="{{ route('development.index') }}" class="{{ $card }}">
<div class="{{ $modIcon }}">
<svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-xs">Gelişim</span>
</a>
</div>
</section>

<section class="px-6 mb-8">
<h3 class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-4 px-1">Rehber</h3>
<div class="grid grid-cols-2 gap-3">
<a href="{{ route('teething.index') }}" class="bg-white border border-slate-200/90 rounded-2xl shadow-sm p-4 flex items-center gap-4 hover:border-slate-300 hover:shadow transition-all active:scale-[0.98]">
<div class="w-10 h-10 rounded-xl flex items-center justify-center bg-slate-100 ring-1 ring-slate-200/80">
<svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-sm">Diş Takvimi</span>
</a>
<a href="{{ route('sleep-guide.index') }}" class="bg-white border border-slate-200/90 rounded-2xl shadow-sm p-4 flex items-center gap-4 hover:border-slate-300 hover:shadow transition-all active:scale-[0.98]">
<div class="w-10 h-10 rounded-xl flex items-center justify-center bg-slate-100 ring-1 ring-slate-200/80">
<svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-semibold text-sm">Uyku Rehberi</span>
</a>
</div>
</section>

<section class="px-6 mb-12">
<h3 class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-4 px-1">Ayarlar</h3>
<div class="space-y-2">
<a href="{{ route('profile') }}" class="block bg-white border border-slate-200/90 rounded-2xl shadow-sm p-4 flex justify-between items-center hover:border-slate-300 transition-colors">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg flex items-center justify-center bg-slate-100 ring-1 ring-slate-200/80">
<svg class="h-4 w-4 text-slate-600" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-slate-700 font-medium text-sm">Profil</span>
</div>
<svg class="h-5 w-5 text-slate-300" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path clip-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" fill-rule="evenodd"></path>
</svg>
</a>
</div>
</section>

<x-bottom-nav />
</body></html>
