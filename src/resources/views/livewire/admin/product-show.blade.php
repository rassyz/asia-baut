<div class="flex w-full flex-1 flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:heading size="xl">{{ $product->name }}</flux:heading>
        <flux:button :href="route('admin.products.index')" wire:navigate>{{ __('Kembali ke Daftar') }}</flux:button>
    </div>

    @if (session('status'))
        <p class="rounded-md bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950 dark:text-green-300">{{ session('status') }}</p>
    @endif

    <div class="grid gap-4 lg:grid-cols-2">
        <x-card title="Informasi Produk">
            <dl class="flex flex-col gap-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Kode') }}</dt>
                    <dd class="font-mono text-[13px] font-medium">{{ $product->code }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Merek') }}</dt>
                    <dd class="font-medium">{{ $product->brand ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Tanggal pembelian') }}</dt>
                    <dd class="font-medium tabular-nums">{{ $product->purchase_date->format('d M Y') }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Garansi berakhir') }}</dt>
                    <dd class="font-medium tabular-nums">{{ $product->warrantyEndsAt()->format('d M Y') }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Status garansi') }}</dt>
                    <dd>
                        @if ($product->warrantyIsActive())
                            <span class="inline-flex items-center rounded-full bg-status-done-bg px-2.5 py-1 text-xs font-semibold text-status-done-fg">{{ __('Aktif') }}</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-red-700 px-2.5 py-1 text-xs font-semibold text-white">{{ __('Habis') }}</span>
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Level koreksi QR') }}</dt>
                    <dd class="font-medium">{{ $product->qr_correction_level }} (±30%)</dd>
                </div>
            </dl>

            <div class="mt-6">
                <flux:button :href="route('admin.products.edit', $product)" wire:navigate>{{ __('Ubah Produk') }}</flux:button>
            </div>
        </x-card>

        <x-card title="QR Code Produk">
            <div class="flex flex-col items-center gap-4">
                <div class="rounded-lg bg-white p-3 ring-1 ring-zinc-200 [&>svg]:h-56 [&>svg]:w-56">
                    {!! $qrSvg !!}
                </div>
                <p class="w-full text-center font-mono text-xs break-all text-zinc-500 dark:text-zinc-400">{{ $payload }}</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <flux:button variant="primary" :href="route('admin.products.qr-png', $product)">{{ __('Unduh PNG') }}</flux:button>
                    <flux:button :href="route('admin.products.print', $product)" target="_blank">{{ __('Cetak Label') }}</flux:button>
                </div>
                <flux:text class="text-center text-xs">{{ __('Halaman tujuan QR adalah halaman publik produk (Fase 3.2); sebelum fase itu selesai, hasil scan masih 404 — itu wajar.') }}</flux:text>
            </div>
        </x-card>
    </div>
</div>
