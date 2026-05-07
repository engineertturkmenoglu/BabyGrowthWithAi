<?php

namespace App\Livewire\Admin;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\Baby;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $today = now()->startOfDay();
        $sevenDaysAgo = now()->subDays(6)->startOfDay();

        $ticketStats = [
            'total'       => SupportTicket::count(),
            'open'        => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'urgent'      => SupportTicket::where('priority', 'urgent')->count(),
        ];

        $latestTickets = SupportTicket::with('user')
            ->withCount('replies')
            ->latest()
            ->limit(5)
            ->get();

        $userStats = [
            'total'  => User::count(),
            'admins' => User::where('is_admin', true)->count(),
            'today'  => User::whereDate('created_at', $today)->count(),
        ];

        $systemStats = [
            'babies'             => Baby::count(),
            'ai_conversations'   => AiConversation::count(),
            'ai_messages'        => AiMessage::count(),
            'tickets_today'      => SupportTicket::whereDate('created_at', $today)->count(),
            'avg_response_hours' => $this->avgFirstResponseHours(),
        ];

        // Last 7 days signups & tickets chart
        $signupSeries = $this->dailySeries(User::query(), $sevenDaysAgo);
        $ticketSeries = $this->dailySeries(SupportTicket::query(), $sevenDaysAgo);

        return view('livewire.admin.dashboard', [
            'ticketStats'   => $ticketStats,
            'latestTickets' => $latestTickets,
            'userStats'     => $userStats,
            'systemStats'   => $systemStats,
            'signupSeries'  => $signupSeries,
            'ticketSeries'  => $ticketSeries,
        ]);
    }

    private function avgFirstResponseHours(): ?float
    {
        $tickets = SupportTicket::whereNotNull('last_replied_at')
            ->select(['created_at', 'last_replied_at'])
            ->get();

        if ($tickets->isEmpty()) {
            return null;
        }

        $sum = $tickets->sum(fn ($t) => $t->created_at->diffInMinutes($t->last_replied_at));

        return round(($sum / $tickets->count()) / 60, 1);
    }

    private function dailySeries($query, Carbon $since): array
    {
        $rows = (clone $query)
            ->where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day')
            ->all();

        $series = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $since->copy()->addDays($i)->toDateString();
            $series[] = [
                'label' => $since->copy()->addDays($i)->format('d M'),
                'value' => (int) ($rows[$date] ?? 0),
            ];
        }

        return $series;
    }
}
