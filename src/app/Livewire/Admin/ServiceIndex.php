<?php

namespace App\Livewire\Admin;

use App\Models\Service;
use App\Services\QueueService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Antrean Service')]
class ServiceIndex extends Component
{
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
            ->get();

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
            'awaitingPickup' => $awaitingPickup,
            'doneToday' => $doneToday,
        ]);
    }
}
