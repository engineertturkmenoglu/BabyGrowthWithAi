<?php

namespace App\Livewire\Admin;

use App\Models\Baby;
use App\Models\SupportTicket;
use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public string $view = 'list'; // list | detail

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'role', except: '')]
    public string $filterRole = ''; // '' | admin | user

    public ?int $activeUserId = null;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterRole(): void { $this->resetPage(); }

    public function openUser(int $userId): void
    {
        if (! User::find($userId)) {
            return;
        }

        $this->activeUserId = $userId;
        $this->view = 'detail';
    }

    public function goBack(): void
    {
        $this->view = 'list';
        $this->activeUserId = null;
    }

    public function toggleAdmin(int $userId): void
    {
        $user = User::find($userId);
        if (! $user) return;

        if ($user->id === auth()->id()) {
            session()->flash('admin_users_error', 'Kendi admin yetkinizi değiştiremezsiniz.');
            return;
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        session()->flash(
            'admin_users_success',
            $user->is_admin
                ? "{$user->name} artık admin."
                : "{$user->name} artık standart kullanıcı."
        );
    }

    public function deleteUser(int $userId): void
    {
        $user = User::find($userId);
        if (! $user) return;

        if ($user->id === auth()->id()) {
            session()->flash('admin_users_error', 'Kendi hesabınızı silemezsiniz.');
            return;
        }

        $name = $user->name;
        $user->delete();

        if ($this->activeUserId === $userId) {
            $this->goBack();
        }

        session()->flash('admin_users_success', "{$name} silindi.");
    }

    public function render()
    {
        $users = User::query()
            ->withCount(['babies', 'supportTickets'])
            ->when($this->search, fn ($q) => $q->where(function ($q2) {
                $term = '%'.$this->search.'%';
                $q2->where('name', 'like', $term)->orWhere('email', 'like', $term);
            }))
            ->when($this->filterRole === 'admin', fn ($q) => $q->where('is_admin', true))
            ->when($this->filterRole === 'user', fn ($q) => $q->where('is_admin', false))
            ->latest()
            ->paginate(20);

        $activeUser = null;
        $userTickets = collect();
        $userBabies = collect();

        if ($this->activeUserId) {
            $activeUser = User::find($this->activeUserId);
            if ($activeUser) {
                $userTickets = SupportTicket::where('user_id', $activeUser->id)
                    ->withCount('replies')
                    ->latest()
                    ->limit(20)
                    ->get();
                $userBabies = Baby::where('user_id', $activeUser->id)->get();
            }
        }

        return view('livewire.admin.user-management', [
            'users'       => $users,
            'activeUser'  => $activeUser,
            'userTickets' => $userTickets,
            'userBabies'  => $userBabies,
        ]);
    }
}
