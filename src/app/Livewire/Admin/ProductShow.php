<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use App\Services\QrCodeService;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Produk')]
class ProductShow extends Component
{
    public Product $product;

    public function mount(Product $product): void
    {
        $this->product = $product;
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
