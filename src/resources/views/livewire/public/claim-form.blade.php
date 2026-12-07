<div class="flex flex-col gap-4">
    <div>
        <a href="{{ route('produk.show', $product->qr_token) }}" class="text-sm font-medium text-brand hover:text-brand-hover">&larr; {{ __('Kembali ke Info Produk') }}</a>
        <h1 class="mt-2 text-xl font-bold">{{ __('Ajukan Klaim Garansi') }}</h1>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">{{ $product->name }} <span class="font-mono text-[13px]">({{ $product->code }})</span></p>
    </div>

    @if ($submitted)
        <x-card>
            <div class="flex flex-col items-center gap-3 py-4 text-center">
                <flux:icon icon="check-circle" class="size-12 text-green-600" />
                <p class="text-lg font-bold">{{ __('Klaim Terkirim') }}</p>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">
                    {{ __('Terima kasih. Klaim Anda akan divalidasi oleh admin toko. Setelah disetujui, bawa atau kirim produk Anda ke toko — antrean service dimulai saat produk kami terima secara fisik.') }}
                </p>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">
                    {{ __('Pantau statusnya kapan saja dengan men-scan kembali QR pada produk Anda.') }}
                </p>
                <a href="{{ route('produk.show', $product->qr_token) }}" class="mt-2 flex min-h-12 w-full items-center justify-center rounded-md bg-brand px-4 text-sm font-semibold text-white hover:bg-brand-hover">
                    {{ __('Lihat Info Produk') }}
                </a>
            </div>
        </x-card>
    @elseif (! $warrantyActive)
        <x-card>
            <p class="text-sm font-medium text-red-700 dark:text-red-400">
                {{ __('Masa garansi produk ini sudah berakhir (:tanggal), sehingga klaim garansi tidak dapat diajukan. Silakan hubungi toko untuk opsi service berbayar.', ['tanggal' => $product->warrantyEndsAt()->format('d M Y')]) }}
            </p>
        </x-card>
    @else
        <x-card>
            <form wire:submit="submit" class="flex flex-col gap-4">
                @error('product')
                    <p class="rounded-md bg-red-50 px-3 py-2 text-sm font-medium text-red-700 dark:bg-red-950 dark:text-red-300">{{ $message }}</p>
                @enderror

                <flux:input wire:model="name" :label="__('Nama Anda')" required />
                <flux:input wire:model="phone" :label="__('Nomor HP / WhatsApp')" :description="__('Dipakai untuk mengenali Anda dan menghubungi Anda soal service ini.')" required />
                <flux:input wire:model="email" type="email" :label="__('Email (opsional)')" />
                <flux:textarea wire:model="address" :label="__('Alamat (opsional)')" :description="__('Berguna bila produk dikirim kembali lewat ekspedisi setelah selesai.')" rows="2" />
                <flux:textarea wire:model="issue_description" :label="__('Keluhan / Kerusakan')" :description="__('Ceritakan masalah produk Anda serinci mungkin.')" rows="4" required />
                <flux:input wire:model="order_id" :label="__('No. Pesanan / Invoice (bila ada)')" :description="__('Untuk pembelian lewat marketplace. Kosongkan bila beli langsung di toko.')" />

                <div>
                    <flux:input wire:model="purchase_proof" type="file" :label="__('Bukti Pembelian (wajib)')" :description="__('Foto nota toko atau invoice marketplace. JPG/PNG/WebP/PDF, maks 5 MB.')" required />
                    <div wire:loading wire:target="purchase_proof" class="mt-1 text-xs text-zinc-500">{{ __('Mengunggah...') }}</div>
                    @if ($purchase_proof && str_starts_with($purchase_proof->getMimeType(), 'image/'))
                        <img src="{{ $purchase_proof->temporaryUrl() }}" alt="{{ __('Pratinjau bukti pembelian') }}" class="mt-2 max-h-48 rounded-md ring-1 ring-zinc-200" />
                    @endif
                </div>

                <div>
                    <flux:input wire:model="unboxing_video" type="file" :label="__('Video Unboxing (opsional)')" :description="__('MP4/MOV/WebM, maks 20 MB. Membantu mempercepat validasi.')" />
                    <div wire:loading wire:target="unboxing_video" class="mt-1 text-xs text-zinc-500">{{ __('Mengunggah...') }}</div>
                </div>

                <flux:button variant="primary" type="submit" class="w-full">
                    <span wire:loading.remove wire:target="submit">{{ __('Kirim Klaim') }}</span>
                    <span wire:loading wire:target="submit">{{ __('Mengirim...') }}</span>
                </flux:button>
            </form>
        </x-card>
    @endif
</div>
