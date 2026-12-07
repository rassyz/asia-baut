<?php

namespace App\Livewire\Admin;

use App\Enums\ServiceStatus;
use App\Models\Service;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Riwayat Service')]
class ServiceHistory extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    /** '' = semua status */
    #[Url]
    public string $status = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $services = Service::query()
            ->with(['product', 'customer', 'technician'])
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where(fn ($sub) => $sub
                    ->whereHas('product', fn ($p) => $p->where('name', 'ilike', $term)->orWhere('code', 'ilike', $term))
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'ilike', $term)->orWhere('phone', 'ilike', $term)));
            })
            ->latest('created_at')
            ->paginate(15);

        return view('livewire.admin.service-history', [
            'services' => $services,
            'statuses' => ServiceStatus::cases(),
        ]);
    }
}
