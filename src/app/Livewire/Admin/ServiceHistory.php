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
            ->when($this->status !== '', fn($q) => $q->where('status', $this->status))
            ->when($this->search !== '', function ($q) {
                $term = '%' . $this->search . '%';
                $q->where(fn($sub) => $sub
                    ->whereHas('product', fn($p) => $p->where('name', 'ilike', $term)->orWhere('code', 'ilike', $term))
                    ->orWhereHas('customer', fn($c) => $c->where('name', 'ilike', $term)->orWhere('phone', 'ilike', $term)));
            })
            ->latest('created_at')
            ->paginate(15);

        // Statistik kartu atas halaman Riwayat (dihitung dari data nyata).
        $selesai = Service::query()
            ->whereNotNull('received_at')
            ->whereNotNull('completed_at')
            ->select(['received_at', 'completed_at'])
            ->get();
        $rataRataHari = $selesai->isEmpty()
            ? null
            : $selesai->avg(fn(Service $s) => $s->received_at->diffInMinutes($s->completed_at)) / 60 / 24;

        return view('livewire.admin.service-history', [
            'services' => $services,
            'statuses' => ServiceStatus::cases(),
            'stats' => [
                'tuntas_bulan_ini' => Service::where('status', 'picked')
                    ->whereMonth('picked_at', now()->month)
                    ->whereYear('picked_at', now()->year)->count(),
                'total_service' => Service::count(),
                'rata_rata_hari' => $rataRataHari,
                'diambil_toko' => Service::where('pickup_method', 'toko')->count(),
                'dikirim_ekspedisi' => Service::where('pickup_method', 'ekspedisi')->count(),
            ],
        ]);
    }
}
