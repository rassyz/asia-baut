<?php

namespace App\Livewire\Admin;

use App\Enums\ServiceStatus;
use App\Models\Service;
use App\Services\QueueService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Antrean Service')]
class ServiceIndex extends Component
{
    use WithPagination;

    public function receive(int $serviceId, QueueService $queue): void
    {
        $service = Service::findOrFail($serviceId);

        if ($service->received_at !== null) {
            return;
        }

        $queue->receive($service, Auth::user());
        session()->flash('status', "Barang diterima. Nomor antrean {$service->refresh()->queue_number} untuk {$service->product->name}.");
    }

    public function render()
    {
        $awaiting = Service::with(['product', 'customer', 'claim'])
            ->whereNull('received_at')
            ->oldest('created_at')
            ->get();

        $queue = Service::with(['product', 'customer', 'technician'])
            ->whereNotNull('received_at')
            ->whereIn('status', ['waiting', 'progress', 'on_hold'])
            ->orderBy('received_at')
            ->paginate(10, ['*'], 'antrean');

        $berjalan = Service::with(['product', 'customer', 'technician'])
            ->whereNotNull('received_at')
            ->where('status', ServiceStatus::Progress)
            ->orderBy('received_at')
            ->first()
            ?? Service::with(['product', 'customer', 'technician'])
            ->whereNotNull('received_at')
            ->whereIn('status', ['waiting', 'progress', 'on_hold'])
            ->orderBy('received_at')
            ->first();

        $menungguList = Service::with(['product', 'customer', 'technician'])
            ->whereNotNull('received_at')
            ->where('status', ServiceStatus::Waiting)
            ->orderBy('received_at')
            ->limit(4)
            ->get();

        $berikutnya = $berjalan && $berjalan->status === ServiceStatus::Progress
            ? $menungguList->first()
            : $menungguList->skip(1)->first();

        $setelahnya = $menungguList
            ->filter(fn($s) => ! in_array($s->id, array_filter([$berjalan?->id, $berikutnya?->id])))
            ->take(2);

        $awaitingPickup = Service::with(['product', 'customer'])
            ->where('status', 'done')
            ->orderBy('completed_at')
            ->get();

        $doneToday = Service::with(['product', 'customer'])
            ->whereIn('status', ['done', 'picked'])
            ->whereDate('received_at', today())
            ->orderBy('received_at')
            ->get();

        return view('livewire.admin.service-index', [
            'awaiting' => $awaiting,
            'queue' => $queue,
            'berjalan' => $berjalan,
            'berikutnya' => $berikutnya,
            'setelahnya' => $setelahnya,
            'awaitingPickup' => $awaitingPickup,
            'doneToday' => $doneToday,
        ]);
    }
}
