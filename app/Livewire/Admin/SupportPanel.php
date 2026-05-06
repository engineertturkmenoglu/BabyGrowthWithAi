<?php

namespace App\Livewire\Admin;

use App\Models\SupportTicket;
use App\Models\SupportTicketReply;
use Livewire\Component;
use Livewire\Attributes\Validate;

class SupportPanel extends Component
{
    public string $view = 'list'; // list | detail

    public string $filterStatus = '';
    public string $filterPriority = '';
    public string $search = '';

    public ?int $activeTicketId = null;

    #[Validate('required|min:5|max:2000')]
    public string $replyMessage = '';

    #[Validate('in:open,in_progress,answered,closed')]
    public string $newStatus = '';

    #[Validate('in:low,normal,high,urgent')]
    public string $newPriority = '';

    public function mount(): void
    {
        $ticketId = request()->integer('ticket');

        if ($ticketId > 0) {
            $this->openTicket($ticketId);
        }
    }

    public function openTicket(int $ticketId): void
    {
        $ticket = SupportTicket::find($ticketId);
        if (! $ticket) {
            return;
        }

        $this->activeTicketId = $ticketId;
        $this->newStatus      = $ticket->status;
        $this->newPriority    = $ticket->priority;
        $this->replyMessage = '';
        $this->view = 'detail';
    }

    public function sendReply(): void
    {
        $this->validate([
            'replyMessage' => 'required|min:5|max:2000',
        ]);

        $ticket = SupportTicket::findOrFail($this->activeTicketId);

        if ($ticket->status === 'closed') {
            return;
        }

        SupportTicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id'   => auth()->id(),
            'message'   => $this->replyMessage,
            'is_admin'  => true,
        ]);

        $ticket->update([
            'status'          => 'answered',
            'last_replied_at' => now(),
        ]);

        $this->newStatus    = 'answered';
        $this->replyMessage = '';
    }

    public function updateStatus(): void
    {
        $this->validate([
            'newStatus' => 'required|in:open,in_progress,answered,closed',
        ]);

        SupportTicket::findOrFail($this->activeTicketId)->update(['status' => $this->newStatus]);
    }

    public function closeTicket(): void
    {
        $ticket = SupportTicket::findOrFail($this->activeTicketId);
        $ticket->update(['status' => 'closed']);

        $this->newStatus = 'closed';
        session()->flash('admin_support_success', 'Talep kapatıldı.');
    }

    public function updatePriority(): void
    {
        $this->validate([
            'newPriority' => 'required|in:low,normal,high,urgent',
        ]);

        SupportTicket::findOrFail($this->activeTicketId)->update(['priority' => $this->newPriority]);
    }

    public function goBack(): void
    {
        $this->view           = 'list';
        $this->activeTicketId = null;
    }

    public function render()
    {
        $query = SupportTicket::with('user')
            ->withCount('replies')
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterPriority, fn ($q) => $q->where('priority', $this->filterPriority))
            ->when($this->search, fn ($q) => $q->where(function ($q2) {
                $q2->where('subject', 'like', '%'.$this->search.'%')
                   ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%'.$this->search.'%')
                       ->orWhere('email', 'like', '%'.$this->search.'%'));
            }))
            ->latest();

        $tickets = $query->get();

        $stats = [
            'total'       => SupportTicket::count(),
            'open'        => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'answered'    => SupportTicket::where('status', 'answered')->count(),
            'closed'      => SupportTicket::where('status', 'closed')->count(),
        ];

        $activeTicket = null;
        $replies      = collect();

        if ($this->activeTicketId) {
            $activeTicket = SupportTicket::with('user', 'replies.user')->find($this->activeTicketId);
            $replies      = $activeTicket?->replies ?? collect();
        }

        return view('livewire.admin.support-panel', [
            'tickets'      => $tickets,
            'stats'        => $stats,
            'activeTicket' => $activeTicket,
            'replies'      => $replies,
        ]);
    }
}
