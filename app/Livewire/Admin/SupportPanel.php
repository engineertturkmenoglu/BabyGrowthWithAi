<?php

namespace App\Livewire\Admin;

use App\Models\SupportReplyTemplate;
use App\Models\SupportTicket;
use App\Models\SupportTicketInternalNote;
use App\Models\SupportTicketReply;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class SupportPanel extends Component
{
    use WithPagination;

    public string $view = 'list'; // list | detail

    #[Url(as: 'status', except: '')]
    public string $filterStatus = '';

    #[Url(as: 'priority', except: '')]
    public string $filterPriority = '';

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public ?int $activeTicketId = null;

    #[Validate('required|min:5|max:2000')]
    public string $replyMessage = '';

    #[Validate('in:open,in_progress,answered,closed')]
    public string $newStatus = '';

    #[Validate('in:low,normal,high,urgent')]
    public string $newPriority = '';

    #[Validate('required|min:3|max:2000')]
    public string $internalNote = '';

    // Confirm modals
    public bool $showConfirmClose = false;

    public bool $showConfirmReopen = false;

    public bool $showConfirmDeleteNote = false;

    public ?int $deletingNoteId = null;

    public function mount(): void
    {
        $ticketId = (int) request()->query('ticket', 0);
        if ($ticketId > 0) {
            $this->openTicket($ticketId);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterPriority(): void
    {
        $this->resetPage();
    }

    public function openTicket(int $ticketId): void
    {
        if (! Schema::hasTable('support_tickets')) {
            return;
        }

        $ticket = SupportTicket::find($ticketId);
        if (! $ticket) {
            return;
        }

        $this->resetValidation();
        $this->activeTicketId = $ticketId;
        $this->newStatus = $ticket->status;
        $this->newPriority = $ticket->priority;
        $this->replyMessage = '';
        $this->internalNote = '';
        $this->view = 'detail';
    }

    public function applyTemplate(int $templateId): void
    {
        $template = SupportReplyTemplate::find($templateId);
        if (! $template) {
            return;
        }

        $this->replyMessage = trim(($this->replyMessage ? $this->replyMessage."\n\n" : '').$template->body);
    }

    public function sendReply(): void
    {
        $this->validate(['replyMessage' => 'required|min:5|max:2000']);

        $ticket = SupportTicket::findOrFail($this->activeTicketId);
        if ($ticket->status === 'closed') {
            session()->flash('admin_support_error', 'Kapalı talebe yanıt yazılamaz. Önce talebi yeniden açın.');

            return;
        }

        SupportTicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $this->replyMessage,
            'is_admin' => true,
        ]);

        $ticket->update(['status' => 'answered', 'last_replied_at' => now()]);

        $this->newStatus = 'answered';
        $this->replyMessage = '';
        session()->flash('admin_support_success', 'Yanıt gönderildi.');
    }

    public function addInternalNote(): void
    {
        $this->validate(['internalNote' => 'required|min:3|max:2000']);

        SupportTicketInternalNote::create([
            'ticket_id' => $this->activeTicketId,
            'user_id' => auth()->id(),
            'body' => $this->internalNote,
        ]);

        $this->internalNote = '';
        session()->flash('admin_support_success', 'İç not eklendi.');
    }

    public function askDeleteNote(int $noteId): void
    {
        $this->deletingNoteId = $noteId;
        $this->showConfirmDeleteNote = true;
    }

    public function confirmDeleteNote(): void
    {
        if (! $this->deletingNoteId) {
            return;
        }
        $note = SupportTicketInternalNote::where('ticket_id', $this->activeTicketId)->find($this->deletingNoteId);
        if ($note) {
            $note->delete();
        }

        $this->showConfirmDeleteNote = false;
        $this->deletingNoteId = null;
    }

    public function updateStatus(): void
    {
        $this->validate(['newStatus' => 'required|in:open,in_progress,answered,closed']);
        SupportTicket::findOrFail($this->activeTicketId)->update(['status' => $this->newStatus]);
    }

    public function updatePriority(): void
    {
        $this->validate(['newPriority' => 'required|in:low,normal,high,urgent']);
        SupportTicket::findOrFail($this->activeTicketId)->update(['priority' => $this->newPriority]);
    }

    public function askClose(): void
    {
        $this->showConfirmClose = true;
    }

    public function confirmClose(): void
    {
        $ticket = SupportTicket::findOrFail($this->activeTicketId);
        $ticket->update(['status' => 'closed']);
        $this->newStatus = 'closed';
        $this->showConfirmClose = false;
        session()->flash('admin_support_success', 'Talep kapatıldı.');
    }

    public function askReopen(): void
    {
        $this->showConfirmReopen = true;
    }

    public function confirmReopen(): void
    {
        $ticket = SupportTicket::findOrFail($this->activeTicketId);
        $ticket->update(['status' => 'open']);
        $this->newStatus = 'open';
        $this->showConfirmReopen = false;
        session()->flash('admin_support_success', 'Talep yeniden açıldı.');
    }

    public function goBack(): void
    {
        $this->view = 'list';
        $this->activeTicketId = null;
        $this->dispatch('clear-ticket-query');
    }

    public function render()
    {
        if (! Schema::hasTable('support_tickets')) {
            return view('livewire.admin.support-panel', [
                'tickets' => new LengthAwarePaginator([], 0, 20, request()->integer('page', 1)),
                'stats' => [
                    'total' => 0,
                    'open' => 0,
                    'in_progress' => 0,
                    'answered' => 0,
                    'closed' => 0,
                ],
                'activeTicket' => null,
                'replies' => collect(),
                'internalNotes' => collect(),
                'templates' => collect(),
            ]);
        }

        $repliesTable = Schema::hasTable('support_ticket_replies');

        $tickets = SupportTicket::with('user')
            ->when($repliesTable, fn ($q) => $q->withCount('replies'))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterPriority, fn ($q) => $q->where('priority', $this->filterPriority))
            ->when($this->search, fn ($q) => $q->where(function ($q2) {
                $term = '%'.$this->search.'%';
                $q2->where('subject', 'like', $term)
                    ->orWhere('message', 'like', $term)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term));
            }))
            ->latest()
            ->paginate(20);

        $stats = [
            'total' => SupportTicket::count(),
            'open' => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'answered' => SupportTicket::where('status', 'answered')->count(),
            'closed' => SupportTicket::where('status', 'closed')->count(),
        ];

        $activeTicket = null;
        $replies = collect();
        $internalNotes = collect();
        $templates = collect();

        if ($this->activeTicketId) {
            $eager = ['user'];
            if ($repliesTable) {
                $eager[] = 'replies.user';
            }
            $activeTicket = SupportTicket::with($eager)->find($this->activeTicketId);
            $replies = $repliesTable ? ($activeTicket?->replies ?? collect()) : collect();
            $internalNotes = Schema::hasTable('support_ticket_internal_notes')
                ? SupportTicketInternalNote::with('user')
                    ->where('ticket_id', $this->activeTicketId)
                    ->latest()
                    ->get()
                : collect();
            $templates = Schema::hasTable('support_reply_templates')
                ? SupportReplyTemplate::orderBy('title')->get()
                : collect();
        }

        return view('livewire.admin.support-panel', [
            'tickets' => $tickets,
            'stats' => $stats,
            'activeTicket' => $activeTicket,
            'replies' => $replies,
            'internalNotes' => $internalNotes,
            'templates' => $templates,
        ]);
    }
}
