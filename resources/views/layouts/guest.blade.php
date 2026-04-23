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
    <style>
        body { font-family: 'Inter', sans-serif; }
        .auth-bg {
            background: #0f0a1e;
            background-image:
                radial-gradient(ellipse 100% 65% at -5% -5%,  rgba(124,58,237,.80) 0%, transparent 50%),
                radial-gradient(ellipse 80%  55% at 108% -2%, rgba(236,72,153,.60) 0%, transparent 48%),
                radial-gradient(ellipse 70%  60% at 55%  108%,rgba(6,182,212,.35)  0%, transparent 52%);
        }
        @keyframes blob {
            0%,100% { transform:translate(0,0) scale(1); }
            33%      { transform:translate(18px,-22px) scale(1.05); }
            66%      { transform:translate(-12px,12px) scale(.96); }
        }
        .blob1 { animation: blob 8s ease-in-out infinite; }
        .blob2 { animation: blob 9s ease-in-out infinite; animation-delay:2.5s; }
        .blob3 { animation: blob 10s ease-in-out infinite; animation-delay:5s; }
        .card-glass {
            background: rgba(255,255,255,.97);
            border: 1px solid rgba(255,255,255,.8);
            box-shadow: 0 24px 80px rgba(109,40,217,.18), 0 1px 0 rgba(255,255,255,.9) inset;
            backdrop-filter: blur(24px);
        }
    </style>
</head>
<body class="auth-bg min-h-screen font-sans text-slate-900 antialiased">

    {{-- Blob decorations --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="blob1 absolute -left-28 -top-28 h-[500px] w-[500px] rounded-full opacity-40" style="background:rgba(124,58,237,.55);filter:blur(90px)"></div>
        <div class="blob2 absolute -right-20 top-1/3 h-[420px] w-[420px] rounded-full opacity-30" style="background:rgba(236,72,153,.50);filter:blur(80px)"></div>
        <div class="blob3 absolute bottom-0 left-1/2 h-[360px] w-[640px] -translate-x-1/2 rounded-full opacity-25" style="background:rgba(6,182,212,.45);filter:blur(90px)"></div>
    </div>

    <div class="relative z-10 flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6">

        {{-- Brand --}}
        <a href="{{ route('home') }}" class="group mb-8 flex items-center gap-3 transition hover:scale-[1.02]">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl text-white" style="background:linear-gradient(135deg,#7c3aed,#4f46e5);box-shadow:0 6px 24px rgba(124,58,237,.50)">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-white">BabyGrowthWithAi</h1>
                <p class="text-xs font-medium text-white/55">AI Child Development Coach</p>
            </div>
        </a>

        {{-- Card --}}
        <div class="card-glass w-full max-w-md overflow-hidden rounded-3xl px-7 py-8 sm:px-8">
            {{ $slot }}
        </div>

        <p class="mt-8 text-center text-xs text-white/35">&copy; {{ date('Y') }} BabyGrowthWithAi</p>
    </div>
</body>
</html>
