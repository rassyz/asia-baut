<div class="flex w-full flex-1 flex-col gap-4">
    <flux:heading size="xl">{{ $product ? __('Ubah Produk') : __('Tambah Produk') }}</flux:heading>

    <x-card class="max-w-xl">
        <form wire:submit="save" class="flex flex-col gap-4">
            <flux:input wire:model="name" :label="__('Nama produk')" required />
            <flux:input wire:model="brand" :label="__('Merek (opsional)')" />
            <flux:input wire:model="code" :label="__('Kode produk')" :description="__('Kode unik produk, tercetak juga pada label QR.')" required />
            <flux:input wire:model="purchase_date" type="date" :label="__('Tanggal pembelian')" required />
            <flux:input wire:model="warranty_months" type="number" min="1" max="120" :label="__('Masa garansi (bulan)')" required />

            <div class="flex items-center gap-3 pt-2">
                <flux:button variant="primary" type="submit">{{ __('Simpan') }}</flux:button>
                <flux:button :href="route('admin.products.index')" wire:navigate>{{ __('Batal') }}</flux:button>
            </div>
        </form>
    </x-card>
</div>
