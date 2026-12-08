<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Produk')]
class ProductIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $products = Product::query()
            ->withCount('services')
            ->when($this->search !== '', fn($query) => $query->where(
                fn($sub) => $sub
                    ->where('name', 'ilike', "%{$this->search}%")
                    ->orWhere('code', 'ilike', "%{$this->search}%")
                    ->orWhere('brand', 'ilike', "%{$this->search}%")
            ))
            ->latest()
            ->paginate(10);

        // Statistik kartu atas halaman Produk (dihitung dari data nyata).
        $semuaProduk = Product::query()->select(['purchase_date', 'warranty_months'])->get();
        $garansiAktif = $semuaProduk->filter(fn(Product $p) => $p->warrantyIsActive())->count();

        return view('livewire.admin.product-index', [
            'products' => $products,
            'totalProduk' => $semuaProduk->count(),
            'garansiAktif' => $garansiAktif,
            'garansiHabis' => $semuaProduk->count() - $garansiAktif,
        ]);
    }
}
