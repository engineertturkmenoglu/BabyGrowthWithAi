<div class="flex gap-4 h-[calc(100vh-10rem)]">
    <!-- Conversation List -->
    <div class="hidden lg:flex flex-col w-72 min-w-0 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 dark:border-gray-800">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('messages.conversations') }}</h3>
            <button wire:click="newConversation" class="p-1.5 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto">
            @forelse($conversations as $conv)
                <button wire:click="loadConversation({{ $conv->id }})"
                        class="flex items-center gap-3 w-full px-4 py-3 text-left border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors {{ $conversationId === $conv->id ? 'bg-indigo-50 dark:bg-indigo-950' : '' }}">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $conv->title ?? __('messages.new_conversation') }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $conv->created_at->diffForHumans() }}</p>
                    </div>
                </button>
            @empty
                <div class="px-4 py-8 text-center">
                    <p class="text-xs text-gray-400 dark:text-gray-500">{{ __('messages.no_data') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Chat Area -->
    <div class="flex-1 flex flex-col min-w-0 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <!-- Chat Header -->
        <div class="flex items-center gap-3 px-5 py-3 border-b border-gray-200 dark:border-gray-800">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('messages.ai_coach_title') }}</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    {{ __('messages.messages_remaining', ['count' => $remaining]) }}
                </p>
            </div>
            <button wire:click="newConversation" class="lg:hidden p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </button>
        </div>

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4" id="chat-messages" x-data x-init="$nextTick(() => $el.scrollTop = $el.scrollHeight)" wire:key="messages-{{ $conversationId }}">
            @if($messages->isEmpty())
                <div class="flex flex-col items-center justify-center h-full text-center px-4">
                    <div class="flex items-center justify-center w-16 h-16 mb-4 rounded-2xl bg-purple-100 dark:bg-purple-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('messages.ai_coach_title') }}</h3>
                    @if(__('messages.ai_coach_subtitle'))
                    <p class="text-sm text-gray-500 dark:text-gray-400 max-w-sm mb-4">{{ __('messages.ai_coach_subtitle') }}</p>
                    @endif

                    <div class="grid gap-2 w-full max-w-md">
                        @php
                            $suggestions = app()->getLocale() === 'tr'
                                ? ['Bebeğim gece sık uyanıyor, ne yapmalıyım?', 'Wake window nedir?', '4 ay uyku regresyonu hakkında bilgi verir misin?']
                                : ['My baby wakes up frequently at night, what should I do?', 'What are wake windows?', 'Tell me about the 4-month sleep regression'];
                        @endphp
                        @foreach($suggestions as $suggestion)
                            <button wire:click="$set('message', '{{ addslashes($suggestion) }}')"
                                    class="px-4 py-2.5 text-sm text-left text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-colors border border-gray-200 dark:border-gray-700">
                                {{ $suggestion }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @else
                @foreach($messages as $msg)
                    @if($msg->role === 'user')
                        <div class="flex justify-end">
                            <div class="max-w-[80%] px-4 py-3 rounded-2xl rounded-br-md bg-indigo-600 text-white">
                                <p class="text-sm whitespace-pre-wrap">{{ $msg->content }}</p>
                                <p class="text-xs text-indigo-200 mt-1">{{ $msg->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                    @elseif($msg->role === 'assistant')
                        <div class="flex gap-3">
                            <div class="flex items-start">
                                <div class="flex items-center justify-center w-8 h-8 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 text-white shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="max-w-[80%] px-4 py-3 rounded-2xl rounded-bl-md bg-gray-100 dark:bg-gray-800">
                                <div class="text-sm text-gray-900 dark:text-gray-100 prose prose-sm dark:prose-invert max-w-none whitespace-pre-wrap">{{ $msg->content }}</div>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $msg->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach

                @if($isLoading)
                    <div class="flex gap-3">
                        <div class="flex items-center justify-center w-8 h-8 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 text-white shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                            </svg>
                        </div>
                        <div class="px-4 py-3 rounded-2xl rounded-bl-md bg-gray-100 dark:bg-gray-800">
                            <div class="flex items-center gap-1">
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms;"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms;"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms;"></div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        <!-- Disclaimer -->
        <div class="px-4 py-1.5 bg-amber-50 dark:bg-amber-950 border-t border-amber-200 dark:border-amber-800">
            <p class="text-xs text-amber-700 dark:text-amber-300 text-center">{{ __('messages.ai_disclaimer') }}</p>
        </div>

        <!-- Input Area -->
        <div class="p-4 border-t border-gray-200 dark:border-gray-800">
            @if($remaining <= 0)
                <div class="flex items-center justify-center gap-2 py-3">
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.daily_limit_reached') }}</p>
                    <a href="{{ route('pricing') }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">
                        {{ __('messages.upgrade_premium') }}
                    </a>
                </div>
            @else
                <form wire:submit="sendMessage" class="flex items-end gap-3">
                    <div class="flex-1">
                        <textarea wire:model="message"
                                  rows="1"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none"
                                  placeholder="{{ __('messages.type_message') }}"
                                  @keydown.enter.prevent="if (!event.shiftKey) { $wire.sendMessage(); }"
                                  {{ $isLoading ? 'disabled' : '' }}>
                        </textarea>
                    </div>
                    <button type="submit"
                            class="flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
                            {{ $isLoading || empty(trim($message)) ? 'disabled' : '' }}>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                        </svg>
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
