<?php

namespace App\Livewire\Support;

use App\Models\SupportTicket;
use App\Models\SupportTicketReply;
use Livewire\Component;
use Livewire\Attributes\Validate;

class SupportCenter extends Component
{
    public string $view = 'list'; // list | create | detail

    // New ticket form
    #[Validate('required|min:5|max:120')]
    public string $subject = '';

    #[Validate('required|min:20|max:2000')]
    public string $message = '';

    #[Validate('in:low,normal,high,urgent')]
    public string $priority = 'normal';

    // Ticket detail
    public ?int $activeTicketId = null;

    #[Validate('required|min:5|max:2000')]
    public string $replyMessage = '';

    public function createTicket(): void
    {
        $this->validate([
            'subject'  => 'required|min:5|max:120',
            'message'  => 'required|min:20|max:2000',
            'priority' => 'in:low,normal,high,urgent',
        ]);

        SupportTicket::create([
            'user_id'  => auth()->id(),
            'subject'  => $this->subject,
            'message'  => $this->message,
            'priority' => $this->priority,
            'status'   => 'open',
        ]);

        $this->reset('subject', 'message', 'priority');
        $this->priority = 'normal';
        $this->view = 'list';

        session()->flash('support_success', 'Destek talebiniz başarıyla oluşturuldu.');
    }

    public function openTicket(int $ticketId): void
    {
        $ticket = SupportTicket::where('user_id', auth()->id())->find($ticketId);
        if (! $ticket) {
            return;
        }

        $this->activeTicketId = $ticketId;
        $this->replyMessage   = '';
        $this->view           = 'detail';
    }

    public function sendReply(): void
    {
        $this->validate([
            'replyMessage' => 'required|min:5|max:2000',
        ]);

        $ticket = SupportTicket::where('user_id', auth()->id())->findOrFail($this->activeTicketId);

        SupportTicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id'   => auth()->id(),
            'message'   => $this->replyMessage,
            'is_admin'  => false,
        ]);

        $ticket->update([
            'status'          => 'open',
            'last_replied_at' => now(),
        ]);

        $this->replyMessage = '';
    }

    public function closeTicket(): void
    {
        $ticket = SupportTicket::where('user_id', auth()->id())->findOrFail($this->activeTicketId);
        $ticket->update(['status' => 'closed']);
    }

    public function goBack(): void
    {
        $this->view           = 'list';
        $this->activeTicketId = null;
    }

    public function render()
    {
        $tickets = SupportTicket::where('user_id', auth()->id())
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
