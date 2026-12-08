<?php

namespace App\Livewire\Admin;

use App\Enums\ClaimStatus;
use App\Models\ServiceClaim;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Klaim Garansi')]
class ClaimIndex extends Component
{
    use WithPagination;

    public string $filter = 'menunggu';

    public string $search = '';

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $claims = ServiceClaim::query()
            ->with(['customer', 'product'])
            ->when($this->filter !== 'semua', fn($query) => $query->where('status', $this->filter))
            ->when($this->search !== '', fn($query) => $query->where(
                fn($sub) => $sub
                    ->whereHas('customer', fn($c) => $c
                        ->where('name', 'ilike', "%{$this->search}%")
                        ->orWhere('phone', 'ilike', "%{$this->search}%"))
                    ->orWhereHas('product', fn($p) => $p
                        ->where('name', 'ilike', "%{$this->search}%")
                        ->orWhere('code', 'ilike', "%{$this->search}%"))
            ))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.claim-index', [
            'claims' => $claims,
            'pendingCount' => ServiceClaim::where('status', ClaimStatus::Menunggu->value)->count(),
            'approvedThisMonth' => ServiceClaim::where('status', ClaimStatus::Disetujui->value)
                ->whereMonth('validated_at', now()->month)
                ->whereYear('validated_at', now()->year)
                ->count(),
        ]);
    }
}
