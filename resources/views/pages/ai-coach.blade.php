<x-app-layout>
    <x-slot name="header">{{ __('messages.ai_coach') }}</x-slot>

    {{-- Edge-to-edge full-height container on mobile so the chat fills
         the viewport like a native messaging app. lg:full-bleed undone
         on desktop where the layout still has the sidebar context. --}}
    <div class="ai-coach-shell -mx-3 sm:-mx-6 lg:-mx-0 -mt-[0.5rem] sm:mt-0">
        <livewire:ai-coach.chat-window />
    </div>
</x-app-layout>
