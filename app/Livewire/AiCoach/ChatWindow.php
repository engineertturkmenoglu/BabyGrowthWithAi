<?php

namespace App\Livewire\AiCoach;

use App\Models\AiConversation;
use App\Services\AiCoachService;
use Livewire\Component;

class ChatWindow extends Component
{
    public ?int $conversationId = null;
    public ?int $babyId = null;
    public string $message = '';
    public bool $isLoading = false;

    protected $listeners = ['baby-selected' => 'onBabySelected'];

    public function mount(): void
    {
        $this->babyId = session('selected_baby_id')
            ?? auth()->user()->babies()->first()?->id;
    }

    public function onBabySelected(int $babyId): void
    {
        $this->babyId = $babyId;
    }

    public function newConversation(): void
    {
        $this->conversationId = null;
    }

    public function loadConversation(int $id): void
    {
        $conversation = auth()->user()->aiConversations()->findOrFail($id);
        $this->conversationId = $conversation->id;
    }

    public function sendMessage(): void
    {
        if (empty(trim($this->message))) return;

        $service = app(AiCoachService::class);

        // Check daily limit
        if ($service->hasExceededDailyLimit(auth()->user())) {
            session()->flash('error', __('messages.daily_limit_reached'));
            return;
        }

        $this->isLoading = true;

        // Get or create conversation
        if (!$this->conversationId) {
            $conversation = auth()->user()->aiConversations()->create([
                'baby_id' => $this->babyId,
            ]);
            $this->conversationId = $conversation->id;
        } else {
            $conversation = auth()->user()->aiConversations()->findOrFail($this->conversationId);
        }

        $userMessage = $this->message;
        $this->message = '';

        // Send to AI
        $service->chat($conversation, $userMessage);

        $this->isLoading = false;
    }

    public function render()
    {
        $conversations = auth()->user()->aiConversations()
            ->latest()
            ->limit(20)
            ->get();

        $messages = collect();
        if ($this->conversationId) {
            $messages = AiConversation::find($this->conversationId)
                ?->messages()
                ->orderBy('created_at')
                ->get() ?? collect();
        }

        $service = app(AiCoachService::class);
        $remaining = $service->getRemainingMessages(auth()->user());

        return view('livewire.ai-coach.chat-window', [
            'conversations' => $conversations,
            'messages' => $messages,
            'remaining' => $remaining,
        ]);
    }
}
