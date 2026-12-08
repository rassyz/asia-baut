<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Kelola Staf')]
class StaffIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $roleFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
    {
        $this->resetPage();
    }

    /**
     * Aktifkan / nonaktifkan akun staf. Akun tidak pernah dihapus:
     * riwayat status service merekam siapa yang mengubahnya.
     */
    public function toggleActive(int $userId): void
    {
        $target = User::findOrFail($userId);

        /** @var User $actor */
        $actor = Auth::user();

        if ($target->is_active) {
            if ($target->is($actor)) {
                session()->flash('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');

                return;
            }

            if ($target->isAdmin() && User::where('role', UserRole::Admin->value)->where('is_active', true)->count() <= 1) {
                session()->flash('error', 'Admin aktif terakhir tidak dapat dinonaktifkan.');

                return;
            }

            $target->update(['is_active' => false]);
            session()->flash('status', 'Akun '.$target->name.' dinonaktifkan.');
        } else {
            $target->update(['is_active' => true]);
            session()->flash('status', 'Akun '.$target->name.' diaktifkan kembali.');
        }
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search !== '', fn ($query) => $query->where(fn ($where) => $where
                ->where('name', 'ilike', '%'.$this->search.'%')
                ->orWhere('email', 'ilike', '%'.$this->search.'%')))
            ->when($this->roleFilter !== '', fn ($query) => $query->where('role', $this->roleFilter))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.staff-index', [
            'users' => $users,
            'totalStaff' => User::count(),
            'totalAdmin' => User::where('role', UserRole::Admin->value)->count(),
            'totalTeknisi' => User::where('role', UserRole::Teknisi->value)->count(),
            'totalNonaktif' => User::where('is_active', false)->count(),
        ]);
    }
}
