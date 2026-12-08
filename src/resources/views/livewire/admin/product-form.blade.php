<div>
    <div class="mx-auto mt-2 max-w-180">
        <a href="{{ route('admin.products.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-label-lg font-semibold text-primary-bright hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>{{ __('Kembali ke Produk') }}</a>
        <h1 class="mt-3 text-headline-lg font-bold">{{ $product ? __('Ubah Produk') : __('Tambah Produk') }}</h1>
        <p class="mt-1 text-body-md text-on-surface-variant">{{ $product ? __('Perbarui data produk. QR Code tidak berubah.') : __('Daftarkan produk baru — QR Code dibuat otomatis setelah produk disimpan.') }}</p>

        <form wire:submit="save" class="card mt-6 flex flex-col gap-5 p-7">
            <div>
                <label for="f-nama" class="text-label-md text-on-surface-variant">{{ __('Nama produk') }}</label>
                <input id="f-nama" type="text" wire:model="name" placeholder="{{ __('cth: Bor Listrik 13mm') }}" class="input mt-2 @error('name') input-error @enderror" @error('name') aria-invalid="true" @enderror>
                @error('name') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="f-merek" class="text-label-md text-on-surface-variant">{{ __('Merek (opsional)') }}</label>
                <input id="f-merek" type="text" wire:model="brand" placeholder="{{ __('cth: Bosch') }}" class="input mt-2 @error('brand') input-error @enderror" @error('brand') aria-invalid="true" @enderror>
                @error('brand') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="f-kode" class="text-label-md text-on-surface-variant">{{ __('Kode produk') }}</label>
                <input id="f-kode" type="text" wire:model="code" class="input mt-2 @error('code') input-error @enderror" @error('code') aria-invalid="true" aria-describedby="kode-hint" @enderror>
                <div class="mt-2 flex flex-wrap gap-2">
                    @error('code') <span class="text-label-md font-medium text-error">{{ $message }}</span> @enderror
                    <span id="kode-hint" class="ml-auto text-label-md text-on-surface-variant">{{ __('Kode unik produk, tercetak juga pada label QR.') }}</span>
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                @if ($product)
                    <div>
                        <label for="f-tanggal" class="text-label-md text-on-surface-variant">{{ __('Tanggal pembelian') }}</label>
                        <input id="f-tanggal" type="date" wire:model="purchase_date" class="input mt-2 @error('purchase_date') input-error @enderror" @error('purchase_date') aria-invalid="true" @enderror>
                        @error('purchase_date') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                    </div>
                @else
                    <div class="info-amber">
                        <span class="material-symbols-outlined shrink-0 text-[18px] text-amber" aria-hidden="true">power_settings_new</span>
                        <p>{{ __('Tanggal pembelian belum diisi — produk lahir sebagai stok dengan QR nonaktif, dan tanggal pembelian diisi saat QR diaktifkan ketika produk terjual.') }}</p>
                    </div>
                @endif
                <div>
                    <label for="f-garansi" class="text-label-md text-on-surface-variant">{{ __('Masa garansi (bulan)') }}</label>
                    <input id="f-garansi" type="number" min="1" max="120" wire:model="warranty_months" class="input mt-2 @error('warranty_months') input-error @enderror" @error('warranty_months') aria-invalid="true" @enderror>
                    @error('warranty_months') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="info-amber">
                <span class="material-symbols-outlined shrink-0 text-[18px] text-amber" aria-hidden="true">info</span>
                <p>{{ __('Setelah disimpan, QR Code Level H untuk produk ini dibuat otomatis satu kali dan dapat diunduh atau dicetak dari halaman Detail Produk.') }}</p>
            </div>
            <div class="flex justify-end gap-3 border-t border-outline-variant pt-5">
                <a href="{{ route('admin.products.index') }}" wire:navigate class="btn btn-dark">{{ __('Batal') }}</a>
                <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
            </div>
        </form>
    </div>
</div>
