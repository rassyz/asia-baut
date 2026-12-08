<?php

namespace App\Livewire\Admin;

use App\Enums\ClaimStatus;
use App\Models\Service;
use App\Models\ServiceClaim;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Klaim')]
class ClaimShow extends Component
{
    public ServiceClaim $claim;

    public string $rejection_reason = '';

    public function mount(ServiceClaim $claim): void
    {
        $this->claim = $claim;
    }

    public function approve(): void
    {
        if ($this->claim->status !== ClaimStatus::Menunggu) {
            return;
        }

        DB::transaction(function (): void {
            $this->claim->update([
                'status' => ClaimStatus::Disetujui,
                'validated_by' => Auth::id(),
                'validated_at' => now(),
                'rejection_reason' => null,
            ]);

            // Satu klaim disetujui = satu data service (unik di DB).
            // received_at & queue_number masih kosong: antrean FCFS baru
            // dimulai saat barang diterima fisik (Fase 3.5).
            Service::create([
                'service_claim_id' => $this->claim->id,
                'product_id' => $this->claim->product_id,
                'customer_id' => $this->claim->customer_id,
                'status' => 'waiting',
            ]);
        });

        $this->claim->refresh();
        session()->flash('status', 'Klaim disetujui. Data service dibuat dan menunggu penerimaan barang.');
    }

    public function reject(): void
    {
        if ($this->claim->status !== ClaimStatus::Menunggu) {
            return;
        }

        $this->validate(
            ['rejection_reason' => ['required', 'string', 'min:5', 'max:500']],
            [
                'rejection_reason.required' => 'Alasan penolakan wajib diisi agar customer paham.',
                'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.'
            ],
        );

        $this->claim->update([
            'status' => ClaimStatus::Ditolak,
            'validated_by' => Auth::id(),
            'validated_at' => now(),
            'rejection_reason' => $this->rejection_reason,
        ]);

        $this->claim->refresh();
        session()->flash('status', 'Klaim ditolak.');
    }

    public function render(QrCodeService $qr)
    {
        $this->claim->load(['customer', 'product', 'validator', 'service']);

        return view('livewire.admin.claim-show', [
            'claim' => $this->claim,
            'qrSvg' => $qr->productSvg($this->claim->product),
        ]);
    }
}
