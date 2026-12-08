<?php

namespace App\Livewire\Teknisi;

use App\Enums\ServiceStatus;
use App\Models\Product;
use App\Models\Service;
use App\Services\ServiceStatusService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Antrean Saya')]
class QueueBoard extends Component
{
    use WithPagination;

    public string $scan = '';

    public function scanQr(): void
    {
        $token = Str::afterLast(trim($this->scan), '/');

        $product = Product::where('qr_token', $token)->first();

        if ($product === null) {
            session()->flash('error', 'Kode QR tidak dikenali. Coba scan ulang.');

            return;
        }

        $service = $product->services()
            ->whereNotNull('received_at')
            ->whereNotIn('status', ['done', 'picked'])
            ->oldest('received_at')
            ->first();

        if ($service === null) {
            session()->flash('error', 'Tidak ada service aktif untuk produk ini.');

            return;
        }

        $this->redirect(route('teknisi.work', $service), navigate: true);
    }

    public function start(int $serviceId, ServiceStatusService $statuses): void
    {
        $service = Service::findOrFail($serviceId);
        $statuses->transition($service, ServiceStatus::Progress, Auth::user());
        session()->flash('status', "Mulai mengerjakan {$service->product->name} (antrean {$service->queue_number}).");
    }

    public function hold(int $serviceId, ServiceStatusService $statuses): void
    {
        $service = Service::findOrFail($serviceId);
        $this->guardMine($service);
        $statuses->transition($service, ServiceStatus::OnHold, Auth::user());
    }

    public function resume(int $serviceId, ServiceStatusService $statuses): void
    {
        $service = Service::findOrFail($serviceId);
        $this->guardMine($service);
        $statuses->transition($service, ServiceStatus::Progress, Auth::user());
    }

    public function finish(int $serviceId, ServiceStatusService $statuses): void
    {
        $service = Service::findOrFail($serviceId);
        $this->guardMine($service);
        $statuses->transition($service, ServiceStatus::Done, Auth::user());
        session()->flash('status', "{$service->product->name} selesai dikerjakan.");
    }

    private function guardMine(Service $service): void
    {
        abort_unless($service->technician_id === Auth::id(), 403);
    }

    public function render()
    {
        $me = Auth::id();

        $mine = Service::with(['product', 'customer'])
            ->where('technician_id', $me)
            ->whereIn('status', ['progress', 'on_hold'])
            ->orderBy('received_at')
            ->get();

        $waiting = Service::with(['product', 'customer', 'claim'])
            ->where('status', 'waiting')
            ->whereNotNull('received_at')
            ->orderBy('received_at')
            ->paginate(10, ['*'], 'menunggu');

        $others = Service::with(['product', 'customer', 'technician'])
            ->whereIn('status', ['progress', 'on_hold'])
            ->where(fn($q) => $q->whereNull('technician_id')->orWhere('technician_id', '!=', $me))
            ->orderBy('received_at')
            ->get();

        return view('livewire.teknisi.queue-board', [
            'mine' => $mine,
            'waiting' => $waiting,
            'others' => $others,
        ]);
    }
}
