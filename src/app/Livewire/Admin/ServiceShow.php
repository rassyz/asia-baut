<?php

namespace App\Livewire\Admin;

use App\Models\Service;
use App\Services\QueueService;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Service')]
class ServiceShow extends Component
{
    public Service $service;

    public function mount(Service $service): void
    {
        $this->service = $service;
    }

    public function receive(QueueService $queue): void
    {
        if ($this->service->received_at !== null) {
            return;
        }

        $queue->receive($this->service, auth()->user());
        $this->service->refresh();
        session()->flash('status', "Barang diterima. Nomor antrean {$this->service->queue_number}.");
    }

    public function render()
    {
        $this->service->load([
            'product', 'customer', 'claim', 'technician',
            'statusHistories.changer', 'statusHistories.onBehalfOf',
        ]);

        return view('livewire.admin.service-show', [
            'service' => $this->service,
        ]);
    }
}
