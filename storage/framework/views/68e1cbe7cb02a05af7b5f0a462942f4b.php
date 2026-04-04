<!DOCTYPE html>

<html lang="tr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport"/>
<title>BabyTrack Premium Dashboard</title>
<!-- Google Fonts: Nunito -->
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Nunito', 'sans-serif'],
          },
          colors: {
            'app-bg': '#F8F7FF',
            'brand-violet': '#8B5CF6',
            'brand-rose': '#EC4899',
          },
          borderRadius: {
            '3xl': '24px',
          }
        }
      }
    }
  </script>
<style data-purpose="custom-gradients">
    /* Custom Gradients as requested */
    .grad-hero { background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%); }
    .icon-violet { background: linear-gradient(135deg, #A78BFA 0%, #7C3AED 100%); }
    .icon-rose { background: linear-gradient(135deg, #F472B6 0%, #DB2777 100%); }
    .icon-blue { background: linear-gradient(135deg, #60A5FA 0%, #2563EB 100%); }
    .icon-emerald { background: linear-gradient(135deg, #34D399 0%, #059669 100%); }
    .icon-amber { background: linear-gradient(135deg, #FBBF24 0%, #D97706 100%); }
    .icon-indigo { background: linear-gradient(135deg, #818CF8 0%, #4F46E5 100%); }
    
    .glass-card {
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .bottom-nav-glass {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border-top: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    /* Hide scrollbar for clean mobile look */
    body::-webkit-scrollbar { display: none; }
    body { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
</head>
<body class="bg-app-bg font-sans pb-24">
<!-- BEGIN: Top Navigation Bar -->
<nav class="flex justify-between items-center p-6" data-purpose="top-nav">
<div class="flex flex-col">
<span class="text-gray-400 text-sm font-semibold">Hoşgeldin Anne,</span>
<h1 class="text-2xl font-extrabold text-gray-800">Elif'in Günlüğü</h1>
</div>
<a href="<?php echo e(route('notifications.index')); ?>" class="relative block w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm hover:bg-gray-50 transition-colors" title="Bildirimler">
<svg class="h-6 w-6 text-brand-violet" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
<span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
</a>
</nav>
<!-- END: Top Navigation Bar -->
<!-- BEGIN: Hero Card -->
<section class="px-6 mb-8" data-purpose="hero-section">
<div class="grad-hero p-6 rounded-3xl shadow-xl shadow-violet-200 relative overflow-hidden">
<!-- Decorative background elements -->
<div class="absolute -top-10 -right-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>
<div class="flex items-center gap-4 relative z-10">
<!-- Baby Avatar -->
<div class="w-16 h-16 bg-white flex items-center justify-center rounded-2xl shadow-inner border-2 border-white/50">
<span class="text-3xl font-extrabold text-brand-violet">E</span>
</div>
<div>
<h2 class="text-white text-xl font-extrabold">Elif Nil</h2>
<p class="text-white/80 font-semibold text-sm">4 Ay 12 Günlük</p>
</div>
</div>
<!-- Status Badges Grid -->
<div class="grid grid-cols-3 gap-2 mt-6">
<div class="glass-card p-2 rounded-xl text-center">
<p class="text-[10px] text-white/70 uppercase font-extrabold tracking-wider">Atak Haftası</p>
<p class="text-white text-xs font-bold">19. Hafta</p>
</div>
<div class="glass-card p-2 rounded-xl text-center">
<p class="text-[10px] text-white/70 uppercase font-extrabold tracking-wider">Son Aşı</p>
<p class="text-white text-xs font-bold">Verem (BCG)</p>
</div>
<div class="glass-card p-2 rounded-xl text-center">
<p class="text-[10px] text-white/70 uppercase font-extrabold tracking-wider">Diş Çıkarma</p>
<p class="text-white text-xs font-bold">%20 Tamam</p>
</div>
</div>
</div>
</section>
<!-- END: Hero Card -->
<!-- BEGIN: Main Modules Section -->
<section class="px-6 mb-8" data-purpose="ana-moduller">
<h3 class="text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-4 px-1">Ana Modüller</h3>
<div class="grid grid-cols-3 gap-4">
<!-- Module Card: Bebekler -->
<a href="<?php echo e(route('babies.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-violet w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">Bebekler</span>
</a>
<!-- Module Card: Uyku -->
<a href="<?php echo e(route('sleep.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-indigo w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">Uyku</span>
</a>
<!-- Module Card: Beslenme -->
<a href="<?php echo e(route('feeding.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-rose w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">Beslenme</span>
</a>
<!-- Module Card: Bez Takibi -->
<a href="<?php echo e(route('diaper.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-blue w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">Bez Takibi</span>
</a>
<!-- Module Card: Büyüme -->
<a href="<?php echo e(route('growth.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-emerald w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">Büyüme</span>
</a>
<!-- Module Card: Sağlık -->
<a href="<?php echo e(route('health.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-rose w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">Sağlık</span>
</a>
</div>
</section>
<!-- END: Main Modules Section -->
<!-- BEGIN: Analysis Section -->
<section class="px-6 mb-8" data-purpose="analiz-bolumu">
<h3 class="text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-4 px-1">Analiz ve AI</h3>
<div class="grid grid-cols-3 gap-4">
<a href="<?php echo e(route('analytics.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-violet w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">İstatistikler</span>
</a>
<a href="<?php echo e(route('insights.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-blue w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.336-6.364l-.707-.707M6.364 18.636l-.707.707M12 21v-1m6.364-1.636l-.707.707M12 7a5 5 0 015 5 5 5 0 01-5 5 5 5 0 01-5-5 5 5 0 015-5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">AI Analizi</span>
</a>
<a href="<?php echo e(route('ai-coach.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-emerald w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">AI Koç</span>
</a>
</div>
</section>
<!-- END: Analysis Section -->
<!-- BEGIN: Tools Section -->
<section class="px-6 mb-8" data-purpose="araclar-bolumu">
<h3 class="text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-4 px-1">Araçlar</h3>
<div class="grid grid-cols-3 gap-4">
<a href="<?php echo e(route('white-noise.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-amber w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">Beyaz Gürültü</span>
</a>
<a href="<?php echo e(route('daily-plan')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-violet w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">Günlük Plan</span>
</a>
<a href="<?php echo e(route('development.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex flex-col items-center text-center hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-rose w-12 h-12 rounded-2xl mb-2 flex items-center justify-center shadow-md">
<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-xs">Gelişim</span>
</a>
</div>
</section>
<!-- END: Tools Section -->
<!-- BEGIN: Guide Section -->
<section class="px-6 mb-8" data-purpose="rehber-bolumu">
<h3 class="text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-4 px-1">Rehber</h3>
<div class="grid grid-cols-2 gap-4">
<a href="<?php echo e(route('teething.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex items-center gap-4 hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-amber w-10 h-10 rounded-xl flex items-center justify-center shadow-sm">
<svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-sm">Diş Takvimi</span>
</a>
<a href="<?php echo e(route('sleep-guide.index')); ?>" class="bg-white p-4 rounded-3xl shadow-sm flex items-center gap-4 hover:bg-gray-50 transition-colors active:scale-95">
<div class="icon-indigo w-10 h-10 rounded-xl flex items-center justify-center shadow-sm">
<svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-extrabold text-sm">Uyku Rehberi</span>
</a>
</div>
</section>
<!-- END: Guide Section -->
<!-- BEGIN: Settings Section -->
<section class="px-6 mb-12" data-purpose="ayarlar-bolumu">
<h3 class="text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-4 px-1">Ayarlar</h3>
<div class="space-y-3">
<a href="<?php echo e(route('profile')); ?>" class="block bg-white p-4 rounded-2xl shadow-sm flex justify-between items-center hover:bg-gray-50 transition-colors">
<div class="flex items-center gap-3">
<div class="icon-violet w-8 h-8 rounded-lg flex items-center justify-center">
<svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</div>
<span class="text-gray-700 font-bold">Profil</span>
</div>
<svg class="h-5 w-5 text-gray-300" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path clip-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" fill-rule="evenodd"></path>
</svg>
</a>
</div>
</section>
<!-- END: Settings Section -->
<!-- BEGIN: Bottom Navigation -->
<?php if (isset($component)) { $__componentOriginal91530f48093dbfe9d7d6cfefc4ce84c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91530f48093dbfe9d7d6cfefc4ce84c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bottom-nav','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bottom-nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91530f48093dbfe9d7d6cfefc4ce84c1)): ?>
<?php $attributes = $__attributesOriginal91530f48093dbfe9d7d6cfefc4ce84c1; ?>
<?php unset($__attributesOriginal91530f48093dbfe9d7d6cfefc4ce84c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91530f48093dbfe9d7d6cfefc4ce84c1)): ?>
<?php $component = $__componentOriginal91530f48093dbfe9d7d6cfefc4ce84c1; ?>
<?php unset($__componentOriginal91530f48093dbfe9d7d6cfefc4ce84c1); ?>
<?php endif; ?>
<!-- END: Bottom Navigation -->
</body></html>
<?php /**PATH /var/www/html/resources/views/dashboard.blade.php ENDPATH**/ ?>