<?php

namespace App\Livewire\Public;

use App\Models\Product;
use App\Services\QrCodeService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Info Produk')]
class ProductPage extends Component
{
    public Product $product;

    public function mount(string $token): void
    {
        // Token QR adalah satu-satunya kunci akses halaman publik ini.
        // Token salah/tidak dikenal -> 404.
        $this->product = Product::query()
            ->where('qr_token', $token)
            ->firstOrFail();
    }

    public function render(QrCodeService $qr)
    {
        $services = $this->product->services()
            ->with('claim')
            ->latest('created_at')
            ->get();

        return view('livewire.public.product-page', [
            'qrSvg' => $qr->productSvg($this->product),
            'product' => $this->product,
            'services' => $services,
            'activeService' => $services->first(
                fn($service) => ! in_array($service->status->value, ['done', 'picked'], true)
            ),
            // Service terbaru yang sudah selesai tapi belum diambil customer.
            'readyService' => $services->first(
                fn($service) => $service->status->value === 'done'
            ),
        ]);
    }
}
