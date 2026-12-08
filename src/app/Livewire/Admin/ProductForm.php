<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Form Produk')]
class ProductForm extends Component
{
    public ?Product $product = null;

    public string $name = '';

    public string $brand = '';

    public string $code = '';

    public string $purchase_date = '';

    public int $warranty_months = 12;

    public function mount(?Product $product = null): void
    {
        if ($product?->exists) {
            $this->product = $product;
            $this->name = $product->name;
            $this->brand = $product->brand ?? '';
            $this->code = $product->code;
            $this->purchase_date = $product->purchase_date?->format('Y-m-d') ?? '';
            $this->warranty_months = $product->warranty_months;
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('products', 'code')->ignore($this->product)],
            // Tanggal pembelian hanya wajib saat mengoreksi produk yang
            // sudah aktif; produk baru diisi nanti saat aktivasi QR.
            'purchase_date' => [$this->product?->is_active ? 'required' : 'nullable', 'date'],
            'warranty_months' => ['required', 'integer', 'min:1', 'max:120'],
        ];
    }

    public function save()
    {
        $data = $this->validate();
        $data['brand'] = $data['brand'] === '' ? null : $data['brand'];
        $data['purchase_date'] = ($data['purchase_date'] ?? '') === '' ? null : $data['purchase_date'];

        if ($this->product) {
            $this->product->update($data);
            $product = $this->product;
        } else {
            // qr_token dibuat otomatis oleh model (booted creating).
            $product = Product::create($data);
        }

        session()->flash('status', $this->product ? 'Produk diperbarui.' : 'Produk ditambahkan dan QR dibuat.');

        return $this->redirectRoute('admin.products.show', $product, navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.product-form');
    }
}
