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

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'role', except: '')]
    public string $filterRole = ''; // '' | admin | user

    public ?int $activeUserId = null;
    public bool $showDetailModal = false;

    public bool $showConfirmAdmin = false;
    public bool $showConfirmDelete = false;
    public ?int $pendingActionUserId = null;
    public string $pendingActionLabel = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterRole(): void { $this->resetPage(); }

    public function openUser(int $userId): void
    {
        if (! User::find($userId)) return;
        $this->activeUserId = $userId;
        $this->showDetailModal = true;
    }

    public function askToggleAdmin(int $userId): void
    {
        $user = User::find($userId);
        if (! $user || $user->id === auth()->id()) {
            session()->flash('admin_users_error', 'Kendi yetkinizi değiştiremezsiniz.');
            return;
        }

        $this->pendingActionUserId = $userId;
        $this->pendingActionLabel = $user->is_admin
            ? "{$user->name} adlı kullanıcının admin yetkisini kaldır?"
            : "{$user->name} adlı kullanıcıyı admin yap?";
        $this->showConfirmAdmin = true;
    }

    public function confirmToggleAdmin(): void
    {
        if (! $this->pendingActionUserId) return;
        $user = User::find($this->pendingActionUserId);
        if (! $user || $user->id === auth()->id()) {
            $this->showConfirmAdmin = false;
            return;
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        session()->flash(
            'admin_users_success',
            $user->is_admin ? "{$user->name} artık admin." : "{$user->name} artık standart kullanıcı."
        );

        $this->showConfirmAdmin = false;
        $this->pendingActionUserId = null;
    }

    public function askDeleteUser(int $userId): void
    {
        $user = User::find($userId);
        if (! $user || $user->id === auth()->id()) {
            session()->flash('admin_users_error', 'Kendi hesabınızı silemezsiniz.');
            return;
        }

        $this->pendingActionUserId = $userId;
        $this->pendingActionLabel = "{$user->name} hesabı ve tüm verileri (bebek, talep, kayıt) kalıcı olarak silinecek. Bu işlem geri alınamaz.";
        $this->showConfirmDelete = true;
    }

    public function confirmDeleteUser(): void
    {
        if (! $this->pendingActionUserId) return;
        $user = User::find($this->pendingActionUserId);
        if (! $user || $user->id === auth()->id()) {
            $this->showConfirmDelete = false;
            return;
        }

        $name = $user->name;
        $user->delete();

        if ($this->activeUserId === $this->pendingActionUserId) {
            $this->showDetailModal = false;
            $this->activeUserId = null;
        }

        session()->flash('admin_users_success', "{$name} silindi.");

        $this->showConfirmDelete = false;
        $this->pendingActionUserId = null;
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
            ->paginate(18);

        $activeUser = null;
        $userTickets = collect();
        $userBabies = collect();

        if ($this->activeUserId && $this->showDetailModal) {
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
            'totalCount'  => User::count(),
            'adminCount'  => User::where('is_admin', true)->count(),
            'todayCount'  => User::whereDate('created_at', today())->count(),
        ]);
    }
}
