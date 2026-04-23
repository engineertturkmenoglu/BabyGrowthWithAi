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
        :root {
            --auth-bg: #08111f;
            --auth-line: rgba(148, 163, 184, 0.18);
            --auth-text: rgba(226, 232, 240, 0.74);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(124, 58, 237, 0.26), transparent 26%),
                radial-gradient(circle at bottom right, rgba(37, 99, 235, 0.22), transparent 30%),
                linear-gradient(180deg, #06101d 0%, #091425 100%);
        }

        .auth-shell {
            width: min(1160px, calc(100% - 32px));
            margin: 0 auto;
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(420px, .9fr);
            gap: 28px;
            align-items: center;
            padding: 28px 0;
        }

        .auth-side {
            position: relative;
            overflow: hidden;
            min-height: 680px;
            border-radius: 32px;
            padding: 36px;
            border: 1px solid var(--auth-line);
            background:
                radial-gradient(circle at top right, rgba(96, 165, 250, 0.18), transparent 28%),
                linear-gradient(180deg, rgba(15, 23, 42, 0.9), rgba(10, 17, 31, 0.84));
            box-shadow: 0 32px 80px rgba(2, 6, 23, 0.34);
            color: white;
        }

        .auth-side::before,
        .auth-side::after {
            content: "";
            position: absolute;
            border-radius: 9999px;
            filter: blur(90px);
            pointer-events: none;
            opacity: 0.45;
        }

        .auth-side::before {
            width: 280px;
            height: 280px;
            left: -80px;
            top: 90px;
            background: rgba(124, 58, 237, 0.36);
        }

        .auth-side::after {
            width: 240px;
            height: 240px;
            right: -60px;
            bottom: 80px;
            background: rgba(37, 99, 235, 0.28);
        }

        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            color: white;
            text-decoration: none;
        }

        .auth-brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #7c3aed 0%, #2563eb 100%);
            box-shadow: 0 18px 38px rgba(37, 99, 235, 0.25);
        }

        .auth-copy {
            position: relative;
            z-index: 1;
            margin-top: 78px;
            max-width: 520px;
        }

        .auth-copy-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: rgba(255, 255, 255, 0.04);
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .auth-copy-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: linear-gradient(135deg, #8b5cf6, #60a5fa);
        }

        .auth-copy h1 {
            margin: 18px 0 0;
            font-size: clamp(36px, 5vw, 56px);
            line-height: 1.02;
            letter-spacing: -0.05em;
            font-weight: 900;
        }

        .auth-copy p {
            margin-top: 18px;
            color: var(--auth-text);
            font-size: 17px;
            line-height: 1.8;
        }

        .auth-points {
            display: grid;
            gap: 14px;
            margin-top: 34px;
        }

        .auth-point {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(148, 163, 184, 0.12);
        }

        .auth-point-mark {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(16, 185, 129, 0.14);
            color: #6ee7b7;
            font-size: 14px;
            font-weight: 800;
            flex: 0 0 28px;
        }

        .auth-point-title {
            font-size: 14px;
            font-weight: 700;
            color: #f8fafc;
        }

        .auth-point-copy {
            margin-top: 4px;
            font-size: 13px;
            line-height: 1.7;
            color: rgba(226, 232, 240, 0.62);
        }

        .auth-card-wrap {
            display: flex;
            justify-content: center;
        }

        .auth-card {
            width: min(100%, 480px);
            border-radius: 32px;
            padding: 34px;
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 36px 90px rgba(15, 23, 42, 0.14);
            color: #0f172a;
        }

        .auth-footer {
            margin-top: 22px;
            text-align: center;
            font-size: 12px;
            color: rgba(226, 232, 240, 0.34);
        }

        @media (max-width: 980px) {
            .auth-shell {
                grid-template-columns: 1fr;
                padding: 20px 0;
            }

            .auth-side {
                min-height: auto;
                padding: 28px;
            }

            .auth-copy {
                margin-top: 44px;
            }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    <div class="auth-shell">
        <section class="auth-side">
            <a href="{{ route('home') }}" class="auth-brand">
                <span class="auth-brand-mark">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                </span>
                <span>
                    <span style="display:block;font-size:16px;font-weight:800;letter-spacing:-.03em;">BabyGrowthWithAi</span>
                    <span style="display:block;margin-top:3px;font-size:12px;color:rgba(226,232,240,.52);">AI Child Development Coach</span>
                </span>
            </a>

            <div class="auth-copy">
                <span class="auth-copy-kicker">
                    <span class="auth-copy-dot"></span>
                    {{ app()->getLocale() === 'tr' ? 'Profesyonel ebeveyn paneli' : 'Professional parenting dashboard' }}
                </span>

                <h1>
                    {{ app()->getLocale() === 'tr'
                        ? 'Daha düzenli takip için hesabınıza giriş yapın.'
                        : 'Sign in to a calmer and clearer daily routine.' }}
                </h1>

                <p>
                    {{ app()->getLocale() === 'tr'
                        ? 'Uyku, beslenme, gelişim ve bildirimler aynı ürün deneyiminde birleşir. Hızlı, temiz ve güven veren bir kullanım akışı sunar.'
                        : 'Sleep, feeding, development and reminders come together in one polished product workflow.' }}
                </p>

                <div class="auth-points">
                    <div class="auth-point">
                        <span class="auth-point-mark">✓</span>
                        <div>
                            <div class="auth-point-title">{{ app()->getLocale() === 'tr' ? 'Tek panel' : 'One dashboard' }}</div>
                            <div class="auth-point-copy">{{ app()->getLocale() === 'tr' ? 'Bebeğinizin günlük düzenini tek ekrandan izleyin.' : 'Track your baby’s daily routine from one clear screen.' }}</div>
                        </div>
                    </div>
                    <div class="auth-point">
                        <span class="auth-point-mark">✓</span>
                        <div>
                            <div class="auth-point-title">{{ app()->getLocale() === 'tr' ? 'Akıllı içgörüler' : 'Smart insights' }}</div>
                            <div class="auth-point-copy">{{ app()->getLocale() === 'tr' ? 'Kayıtlardan anlamlı yorumlar ve yönlendirmeler alın.' : 'Turn logs into AI-supported insights and guidance.' }}</div>
                        </div>
                    </div>
                    <div class="auth-point">
                        <span class="auth-point-mark">✓</span>
                        <div>
                            <div class="auth-point-title">{{ app()->getLocale() === 'tr' ? 'Net bildirim akışı' : 'Clear reminder flow' }}</div>
                            <div class="auth-point-copy">{{ app()->getLocale() === 'tr' ? 'Önemli hatırlatmaları uygulama içinde kaçırmadan görün.' : 'Keep important reminders visible inside the app.' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="auth-card-wrap">
            <div class="auth-card">
                {{ $slot }}
            </div>
        </section>
    </div>

    <div class="auth-footer">&copy; {{ date('Y') }} BabyGrowthWithAi</div>
</body>
</html>
