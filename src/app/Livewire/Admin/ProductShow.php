<?php

namespace App\Livewire\Admin;

use App\Enums\ClaimStatus;
use App\Models\Product;
use App\Services\QrCodeService;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Produk')]
class ProductShow extends Component
{
    public Product $product;

    public string $activationDate = '';

    public function mount(Product $product): void
    {
        $this->product = $product;
        $this->activationDate = now()->format('Y-m-d');
    }

    public function activate(): void
    {
        $this->validate([
            'activationDate' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'activationDate.required' => 'Tanggal pembelian wajib diisi.',
            'activationDate.before_or_equal' => 'Tanggal pembelian tidak boleh di masa depan.',
        ]);

        $this->product->update([
            'purchase_date' => $this->activationDate,
            'is_active' => true,
            'activated_at' => now(),
        ]);

        session()->flash('status', __('QR produk diaktifkan. Garansi berjalan sejak :tanggal.', ['tanggal' => $this->product->purchase_date->format('d M Y')]));
    }

    public function deactivate(): void
    {
        // Riwayat tidak boleh menggantung: klaim menunggu atau service
        // berjalan menghalangi penonaktifan.
        $hasPendingClaim = $this->product->claims()
            ->where('status', ClaimStatus::Menunggu->value)
            ->exists();
        $hasActiveService = $this->product->services()
            ->whereNotIn('status', ['done', 'picked'])
            ->exists();

        if ($hasPendingClaim || $hasActiveService) {
            session()->flash('error', __('QR tidak dapat dinonaktifkan: produk ini masih memiliki klaim menunggu atau service yang sedang berjalan.'));

            return;
        }

        $this->product->update(['is_active' => false]);

        session()->flash('status', __('QR produk dinonaktifkan.'));
    }

    public function render(QrCodeService $qr)
    {
        return view('livewire.admin.product-show', [
            'product' => $this->product,
            'qrSvg' => $qr->productSvg($this->product),
            'payload' => $qr->payload($this->product),
            'claims' => $this->product->claims()->latest()->limit(10)->get(),
            'services' => $this->product->services()->latest()->limit(10)->get(),
        ]);
    }
}
