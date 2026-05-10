@once
<style>
    .bottom-nav-glass {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-top: 1px solid rgb(226 232 240 / 0.9);
    }

    .notif-toggle-wrap {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
    }

    .notif-toggle-input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
    }

    .notif-toggle {
        width: 48px;
        height: 28px;
        padding: 0 4px;
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        border: 1px solid rgb(226 232 240);
        background: #e2e8f0;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .notif-toggle-knob {
        width: 20px;
        height: 20px;
        border-radius: 9999px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12);
        transform: translateX(0);
        transition: transform 0.2s ease;
    }

    .notif-toggle-input:checked + .notif-toggle {
        background: #334155;
        border-color: #334155;
    }

    .notif-toggle-input:checked + .notif-toggle .notif-toggle-knob {
        transform: translateX(20px);
    }

    .notif-toggle-input:focus-visible + .notif-toggle {
        outline: 3px solid rgba(51, 65, 85, 0.25);
        outline-offset: 2px;
    }
</style>
@endonce

@php
    $iconSoft = 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300';
@endphp

<div>
    <div class="max-w-md mx-auto space-y-6 pb-8">
        <section class="bg-white dark:bg-stone-800/80 border border-slate-200/90 dark:border-stone-700/75 rounded-2xl shadow-sm p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-slate-500 dark:text-slate-400 text-xs font-medium uppercase tracking-wider">{{ __('messages.notification_center') }}</p>
                    <h2 class="text-slate-900 dark:text-white text-lg font-semibold mt-0.5">{{ __('messages.notification_settings') }}</h2>
                </div>
                <div class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-medium border border-slate-200/80 dark:border-slate-600">
                    {{ __('messages.unread_count', ['count' => $unreadCount]) }}
                </div>
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider px-1">{{ __('messages.notification_preferences') }}</h3>

            <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-slate-200/90 dark:border-stone-700/75 shadow-sm p-2">
                @foreach($notificationTypes as $type => $meta)
                    @php $enabled = !empty($settings[$type]); @endphp
                    <label
                        wire:key="notif-setting-{{ $type }}"
                        class="w-full flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-slate-50 dark:hover:bg-stone-700/55/80 transition-colors text-left cursor-pointer select-none"
                    >
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center {{ $iconSoft }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $meta['icon'] }}" />
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800 dark:text-gray-100 truncate">{{ $meta['label'] }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 dark:text-stone-500 leading-snug">{{ $meta['description'] }}</p>
                        </div>

                        <span class="notif-toggle-wrap">
                            <input
                                type="checkbox"
                                class="notif-toggle-input"
                                wire:model.live="settings.{{ $type }}"
                                @checked($enabled)
                            >
                            <span class="notif-toggle" aria-hidden="true">
                                <span class="notif-toggle-knob"></span>
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
        </section>

        <section class="space-y-3">
            <div class="flex items-center justify-between px-1">
                <h3 class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('messages.recent_notifications') }}</h3>
                @if($unreadCount > 0)
                    <button
                        type="button"
                        wire:click="markAllRead"
                        class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white"
                    >
                        {{ __('messages.mark_all_read') }}
                    </button>
                @endif
            </div>

            @if($notifications->isEmpty())
                <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-slate-200/90 dark:border-stone-700/75 shadow-sm p-6 text-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400 dark:text-stone-500">{{ __('messages.no_notifications_yet') }}</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($notifications as $notification)
                        @php
                            $isUnread = is_null($notification->read_at);
                            $title = $notification->data['title'] ?? \Illuminate\Support\Str::headline(class_basename($notification->type));
                            $body = $notification->data['message'] ?? ($notification->data['body'] ?? null);
                        @endphp
                        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border {{ $isUnread ? 'border-slate-300 dark:border-slate-600' : 'border-slate-200/90 dark:border-stone-700/75' }} shadow-sm p-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $isUnread ? 'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                    </svg>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-semibold text-slate-800 dark:text-gray-100 truncate">{{ $title }}</p>
                                        @if($isUnread)
                                            <span class="w-2 h-2 rounded-full bg-slate-500 dark:bg-slate-400"></span>
                                        @endif
                                    </div>
                                    @if($body)
                                        <p class="text-xs text-slate-500 dark:text-slate-400 dark:text-stone-500 mt-1">{{ $body }}</p>
                                    @endif
                                    <p class="text-[11px] text-slate-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

</div>
