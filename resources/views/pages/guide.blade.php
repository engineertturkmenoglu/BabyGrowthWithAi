<x-app-layout>
    <x-slot name="header">{{ __('messages.guide_title') }}</x-slot>

    @php
        $sections = [
            [
                'title'   => __('messages.guide_section_daily'),
                'grad'    => 'from-violet-500 via-purple-500 to-indigo-600',
                'modules' => [
                    ['route' => 'babies.index',  'title' => __('messages.guide_m_babies_title'),  'body' => __('messages.guide_m_babies_body'),  'features' => null, 'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                    ['route' => 'sleep.index',   'title' => __('messages.guide_m_sleep_title'),   'body' => __('messages.guide_m_sleep_body'),   'features' => __('messages.guide_m_sleep_features'),   'icon' => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z'],
                    ['route' => 'feeding.index', 'title' => __('messages.guide_m_feeding_title'), 'body' => __('messages.guide_m_feeding_body'), 'features' => __('messages.guide_m_feeding_features'), 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                    ['route' => 'diaper.index',  'title' => __('messages.guide_m_diaper_title'),  'body' => __('messages.guide_m_diaper_body'),  'features' => __('messages.guide_m_diaper_features'),  'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
                    ['route' => 'health.index',  'title' => __('messages.guide_m_health_title'),  'body' => __('messages.guide_m_health_body'),  'features' => __('messages.guide_m_health_features'),  'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ],
            ],
            [
                'title'   => __('messages.guide_section_growth'),
                'grad'    => 'from-emerald-500 via-teal-500 to-cyan-600',
                'modules' => [
                    ['route' => 'growth.index',      'title' => __('messages.guide_m_growth_title'),      'body' => __('messages.guide_m_growth_body'),      'features' => __('messages.guide_m_growth_features'),      'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
                    ['route' => 'teething.index',    'title' => __('messages.guide_m_teething_title'),    'body' => __('messages.guide_m_teething_body'),    'features' => __('messages.guide_m_teething_features'),    'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['route' => 'development.index', 'title' => __('messages.guide_m_development_title'), 'body' => __('messages.guide_m_development_body'), 'features' => __('messages.guide_m_development_features'), 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                ],
            ],
            [
                'title'   => __('messages.guide_section_ai'),
                'grad'    => 'from-fuchsia-500 via-pink-500 to-rose-600',
                'modules' => [
                    ['route' => 'ai-coach.index',   'title' => __('messages.guide_m_ai_coach_title'),   'body' => __('messages.guide_m_ai_coach_body'),   'features' => __('messages.guide_m_ai_coach_features'),   'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                    ['route' => 'insights.index',   'title' => __('messages.guide_m_insights_title'),   'body' => __('messages.guide_m_insights_body'),   'features' => __('messages.guide_m_insights_features'),   'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.336-6.364l-.707-.707M12 7a5 5 0 015 5 5 5 0 01-5 5 5 5 0 01-5-5 5 5 0 015-5z'],
                    ['route' => 'analytics.index',  'title' => __('messages.guide_m_analytics_title'),  'body' => __('messages.guide_m_analytics_body'),  'features' => __('messages.guide_m_analytics_features'),  'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
                ],
            ],
            [
                'title'   => __('messages.guide_section_tools'),
                'grad'    => 'from-sky-500 via-blue-500 to-indigo-600',
                'modules' => [
                    ['route' => 'white-noise.index', 'title' => __('messages.guide_m_white_noise_title'), 'body' => __('messages.guide_m_white_noise_body'), 'features' => __('messages.guide_m_white_noise_features'), 'icon' => 'M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z'],
                    ['route' => 'daily-plan',        'title' => __('messages.guide_m_daily_plan_title'),  'body' => __('messages.guide_m_daily_plan_body'),  'features' => __('messages.guide_m_daily_plan_features'),  'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
                    ['route' => 'sleep-guide.index', 'title' => __('messages.guide_m_sleep_guide_title'), 'body' => __('messages.guide_m_sleep_guide_body'), 'features' => __('messages.guide_m_sleep_guide_features'), 'icon' => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25'],
                ],
            ],
            [
                'title'   => __('messages.guide_section_support'),
                'grad'    => 'from-amber-500 via-orange-500 to-rose-500',
                'modules' => [
                    ['route' => 'notifications.index', 'title' => __('messages.guide_m_notifications_title'), 'body' => __('messages.guide_m_notifications_body'), 'features' => __('messages.guide_m_notifications_features'), 'icon' => 'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0'],
                    ['route' => 'support.index',       'title' => __('messages.guide_m_support_title'),       'body' => __('messages.guide_m_support_body'),       'features' => __('messages.guide_m_support_features'),       'icon' => 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
                    ['route' => 'profile',             'title' => __('messages.guide_m_profile_title'),       'body' => __('messages.guide_m_profile_body'),       'features' => __('messages.guide_m_profile_features'),       'icon' => 'M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894zM15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                ],
            ],
        ];

        $quickSteps = [
            ['title' => __('messages.guide_qs_1_title'), 'body' => __('messages.guide_qs_1_body')],
            ['title' => __('messages.guide_qs_2_title'), 'body' => __('messages.guide_qs_2_body')],
            ['title' => __('messages.guide_qs_3_title'), 'body' => __('messages.guide_qs_3_body')],
            ['title' => __('messages.guide_qs_4_title'), 'body' => __('messages.guide_qs_4_body')],
        ];

        $tips = [
            __('messages.guide_tip_1'),
            __('messages.guide_tip_2'),
            __('messages.guide_tip_3'),
            __('messages.guide_tip_4'),
        ];
    @endphp

    <div class="mx-auto max-w-2xl space-y-6 lg:max-w-4xl">

        {{-- Hero --}}
        <section class="relative overflow-hidden rounded-3xl border border-white/50 bg-gradient-to-br from-violet-600 via-indigo-600 to-purple-700 p-5 text-white shadow-xl shadow-violet-500/30 sm:p-7 dark:border-white/10">
            <div class="pointer-events-none absolute -right-12 -top-12 h-44 w-44 rounded-full bg-fuchsia-400/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-12 h-44 w-44 rounded-full bg-cyan-300/30 blur-3xl"></div>
            <div class="relative">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-white/90 backdrop-blur">
                    <span class="h-1 w-1 rounded-full bg-white"></span>
                    {{ __('messages.guide_hero_kicker') }}
                </p>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ __('messages.guide_hero_title') }}</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-white/85 sm:text-base">{{ __('messages.guide_hero_subtitle') }}</p>
            </div>
        </section>

        {{-- Quick start --}}
        <section class="rounded-2xl border border-white/50 bg-white/85 p-5 shadow-sm backdrop-blur-md sm:p-6 dark:border-white/10 dark:bg-[#0d0525]/75">
            <div class="mb-4 flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-white shadow-md shadow-violet-500/40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="text-base font-bold text-slate-900 dark:text-stone-50 sm:text-lg">{{ __('messages.guide_quickstart_title') }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-stone-400 sm:text-sm">{{ __('messages.guide_quickstart_sub') }}</p>
                </div>
            </div>

            <ol class="space-y-3">
                @foreach($quickSteps as $i => $step)
                    <li class="flex items-start gap-3 rounded-xl border border-slate-100 bg-gradient-to-br from-slate-50 to-white p-3 dark:border-stone-700/60 dark:from-stone-800/40 dark:to-stone-900/40">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-violet-600 to-indigo-600 text-xs font-bold text-white shadow-md shadow-violet-500/30">{{ $i + 1 }}</span>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-stone-100">{{ $step['title'] }}</h3>
                            <p class="mt-1 text-[13px] leading-6 text-slate-600 dark:text-stone-400">{{ $step['body'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Module sections --}}
        @foreach($sections as $section)
            <section class="space-y-3">
                <div class="flex items-center gap-2 px-1">
                    <span class="h-2 w-2 rounded-full bg-gradient-to-br {{ $section['grad'] }} shadow-md"></span>
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-500 dark:text-stone-400">{{ $section['title'] }}</h2>
                </div>

                <div class="space-y-3">
                    @foreach($section['modules'] as $m)
                        <a href="{{ route($m['route']) }}" wire:navigate
                           class="tap-press group block overflow-hidden rounded-2xl border border-white/50 bg-white/85 p-4 shadow-sm backdrop-blur-md transition-shadow hover:shadow-md sm:p-5 dark:border-white/10 dark:bg-[#0d0525]/75">
                            <div class="flex items-start gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $section['grad'] }} text-white shadow-md">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $m['icon'] }}"/></svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="truncate text-[15px] font-bold text-slate-900 dark:text-stone-50 sm:text-base">{{ $m['title'] }}</h3>
                                        <svg class="h-4 w-4 shrink-0 text-slate-300 transition-transform group-hover:translate-x-0.5 group-hover:text-violet-500 dark:text-stone-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                    </div>
                                    <p class="mt-1.5 text-[13px] leading-6 text-slate-600 dark:text-stone-300">{{ $m['body'] }}</p>

                                    @if(!empty($m['features']))
                                        <div class="mt-3 rounded-xl border border-slate-100 bg-slate-50/70 px-3 py-2 dark:border-stone-700/60 dark:bg-stone-800/40">
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-stone-400">{{ __('messages.guide_key_features') }}</p>
                                            <p class="mt-1 text-[12px] leading-5 text-slate-700 dark:text-stone-200">{{ $m['features'] }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach

        {{-- Tips --}}
        <section class="rounded-2xl border border-emerald-200/70 bg-gradient-to-br from-emerald-50 via-teal-50 to-white p-5 shadow-sm sm:p-6 dark:border-emerald-900/40 dark:from-emerald-900/15 dark:via-teal-900/10 dark:to-stone-900/40">
            <div class="mb-4 flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-md shadow-emerald-500/30">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                </div>
                <h2 class="text-base font-bold text-slate-900 dark:text-stone-50 sm:text-lg">{{ __('messages.guide_tips_title') }}</h2>
            </div>
            <ul class="space-y-2.5">
                @foreach($tips as $tip)
                    <li class="flex items-start gap-2.5">
                        <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </span>
                        <span class="text-[13px] leading-6 text-slate-700 dark:text-stone-200">{{ $tip }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-app-layout>
