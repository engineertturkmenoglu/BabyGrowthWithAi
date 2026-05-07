<?php

namespace App\Livewire\Support;

use App\Models\SupportTicket;
use App\Models\SupportTicketReply;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Validate;
use Livewire\Component;

class SupportCenter extends Component
{
    public string $view = 'list'; // list | create | detail

    #[Validate('required|min:5|max:120')]
    public string $subject = '';

    #[Validate('required|min:20|max:2000')]
    public string $message = '';

    #[Validate('in:low,normal,high,urgent')]
    public string $priority = 'normal';

    public ?int $activeTicketId = null;

    #[Validate('required|min:5|max:2000')]
    public string $replyMessage = '';

    public bool $showConfirmClose = false;
    public bool $showConfirmReopen = false;

    public function createTicket(): void
    {
        $this->validate([
            'subject'  => 'required|min:5|max:120',
            'message'  => 'required|min:20|max:2000',
            'priority' => 'in:low,normal,high,urgent',
        ]);

        $key = 'support-ticket-create:'.auth()->id();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            session()->flash('support_error', "Çok fazla talep oluşturdunuz. {$seconds} saniye sonra tekrar deneyin.");
            return;
        }

        RateLimiter::hit($key, 3600);

        SupportTicket::create([
            'user_id'  => auth()->id(),
            'subject'  => $this->subject,
            'message'  => $this->message,
            'priority' => $this->priority,
            'status'   => 'open',
        ]);

        $this->reset('subject', 'message');
        $this->priority = 'normal';
        $this->view = 'list';

        session()->flash('support_success', 'Destek talebiniz başarıyla oluşturuldu.');
    }

    public function openTicket(int $ticketId): void
    {
        $ticket = SupportTicket::where('user_id', auth()->id())->find($ticketId);
        if (! $ticket) return;

        $this->resetValidation();
        $this->activeTicketId = $ticketId;
        $this->replyMessage   = '';
        $this->view           = 'detail';
    }

    public function sendReply(): void
    {
        $this->validate(['replyMessage' => 'required|min:5|max:2000']);

        $ticket = SupportTicket::where('user_id', auth()->id())->findOrFail($this->activeTicketId);
        if ($ticket->status === 'closed') return;

        SupportTicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id'   => auth()->id(),
            'message'   => $this->replyMessage,
            'is_admin'  => false,
        ]);

        $newStatus = match ($ticket->status) {
            'answered' => 'open',
            'closed'   => 'closed',
            default    => $ticket->status,
        };

        $ticket->update(['status' => $newStatus, 'last_replied_at' => now()]);
        $this->replyMessage = '';
    }

    public function askClose(): void { $this->showConfirmClose = true; }

    public function confirmClose(): void
    {
        $ticket = SupportTicket::where('user_id', auth()->id())->findOrFail($this->activeTicketId);
        $ticket->update(['status' => 'closed']);
        $this->showConfirmClose = false;
    }

    public function askReopen(): void { $this->showConfirmReopen = true; }

    public function confirmReopen(): void
    {
        $ticket = SupportTicket::where('user_id', auth()->id())->findOrFail($this->activeTicketId);
        if ($ticket->status === 'closed') {
            $ticket->update(['status' => 'open']);
            session()->flash('support_success', 'Talep yeniden açıldı.');
        }
        $this->showConfirmReopen = false;
    }

    public function goBack(): void
    {
        $this->view           = 'list';
        $this->activeTicketId = null;
    }

    public function render()
    {
        $tickets = SupportTicket::where('user_id', auth()->id())
            ->withCount('replies')
            ->latest()
            ->get();

        $activeTicket = null;
        $replies      = collect();

        if ($this->activeTicketId) {
            $activeTicket = SupportTicket::with('replies.user')
                ->where('user_id', auth()->id())
                ->find($this->activeTicketId);
            $replies = $activeTicket?->replies ?? collect();
        }

        return view('livewire.support.support-center', [
            'tickets'      => $tickets,
            'activeTicket' => $activeTicket,
            'replies'      => $replies,
        ]);
    }
}
