<?php

namespace App\Livewire\Admin;

use App\Models\Service;
use App\Enums\ServiceStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\QueueService;
use App\Services\ServiceStatusService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Service')]
class ServiceShow extends Component
{
    public Service $service;

    public ?int $proxyTechnicianId = null;

    public string $proxyNotes = '';

    public function mount(Service $service): void
    {
        $this->service = $service;
    }

    public function receive(QueueService $queue): void
    {
        if ($this->service->received_at !== null) {
            return;
        }

        $queue->receive($this->service, Auth::user());
        $this->service->refresh();
        session()->flash('status', "Barang diterima. Nomor antrean {$this->service->queue_number}.");
    }

    /**
     * Proxy: Admin mengubah status atas nama seorang teknisi.
     * Yang menekan tetap tercatat sebagai changed_by (akun admin ini);
     * teknisi yang dipilih tercatat sebagai on_behalf_of.
     */
    public function proxyTransition(string $to, ServiceStatusService $statuses): void
    {
        $target = ServiceStatus::from($to);

        $this->validate([
            'proxyTechnicianId' => ['required', 'exists:users,id'],
        ], [
            'proxyTechnicianId.required' => 'Pilih dulu teknisi yang diwakilkan.',
        ]);

        $technician = User::findOrFail($this->proxyTechnicianId);

        $statuses->transition(
            $this->service,
            $target,
            Auth::user(),
            $technician,
            filled($this->proxyNotes) ? trim($this->proxyNotes) : null,
        );

        $this->proxyNotes = '';
        $this->service->refresh();
        session()->flash('status', 'Status diperbarui atas nama ' . $technician->name . ': ' . $target->label() . '.');
    }

    /** Serah terima barang ke customer (Done → Picked). */
    public function markPicked(string $method, ServiceStatusService $statuses): void
    {
        $statuses->markPicked($this->service, $method, Auth::user());
        $this->service->refresh();
        session()->flash('status', $method === 'toko'
            ? 'Barang sudah diambil customer di toko. Service tuntas.'
            : 'Barang ditandai dikirim via ekspedisi. Service tuntas.');
    }

    public function render()
    {
        $this->service->load([
            'product',
            'customer',
            'claim',
            'technician',
            'statusHistories.changer',
            'statusHistories.onBehalfOf',
        ]);

        if ($this->proxyTechnicianId === null && $this->service->technician_id !== null) {
            $this->proxyTechnicianId = $this->service->technician_id;
        }

        return view('livewire.admin.service-show', [
            'service' => $this->service,
            'technicians' => User::where('role', UserRole::Teknisi)->orderBy('name')->get(),
            // Picked tidak lewat proxy: serah terima punya kartu sendiri
            // karena wajib memilih metode pengambilan.
            'proxyTargets' => $this->service->received_at !== null
                ? collect(ServiceStatusService::allowedFrom($this->service->status))
                ->reject(fn(ServiceStatus $s) => $s === ServiceStatus::Picked)
                ->values()
                ->all()
                : [],
        ]);
    }
}
