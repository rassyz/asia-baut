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
            ->when($this->search !== '', fn ($query) => $query->where(
                fn ($sub) => $sub
                    ->where('name', 'ilike', "%{$this->search}%")
                    ->orWhere('code', 'ilike', "%{$this->search}%")
                    ->orWhere('brand', 'ilike', "%{$this->search}%")
            ))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.product-index', ['products' => $products]);
    }
}
