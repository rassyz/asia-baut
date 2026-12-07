<?php

namespace App\Livewire\Teknisi;

use App\Enums\ServiceStatus;
use App\Models\Service;
use App\Services\ServiceStatusService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pengerjaan Service')]
class ServiceWork extends Component
{
    public Service $service;

    public string $notes = '';

    public function mount(Service $service): void
    {
        abort_if($service->received_at === null, 404);
        $this->service = $service;
    }

    public function start(ServiceStatusService $statuses): void
    {
        $this->apply($statuses, ServiceStatus::Progress);
    }

    public function hold(ServiceStatusService $statuses): void
    {
        $this->apply($statuses, ServiceStatus::OnHold);
    }

    public function resume(ServiceStatusService $statuses): void
    {
        $this->apply($statuses, ServiceStatus::Progress);
    }

    public function finish(ServiceStatusService $statuses): void
    {
        $this->apply($statuses, ServiceStatus::Done);
    }

    private function apply(ServiceStatusService $statuses, ServiceStatus $to): void
    {
        // Pengerjaan orang lain tidak bisa diambil alih dari layar ini.
        if ($this->service->technician_id !== null && $this->service->technician_id !== Auth::id()) {
            abort(403);
        }

        $statuses->transition(
            $this->service,
            $to,
            Auth::user(),
            null,
            filled($this->notes) ? trim($this->notes) : null,
        );

        $this->notes = '';
        $this->service->refresh();
        session()->flash('status', 'Status diperbarui: '.$to->label().'.');
    }

    public function render()
    {
        $this->service->load(['product', 'customer', 'technician']);

        return view('livewire.teknisi.service-work', [
            'service' => $this->service,
            'isMine' => $this->service->technician_id === Auth::id(),
            'takenByOther' => $this->service->technician_id !== null && $this->service->technician_id !== Auth::id(),
        ]);
    }
}
