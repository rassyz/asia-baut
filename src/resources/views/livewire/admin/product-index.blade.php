<div class="flex w-full flex-1 flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:heading size="xl">{{ __('Produk') }}</flux:heading>
        <flux:button variant="primary" :href="route('admin.products.create')" wire:navigate>{{ __('Tambah Produk') }}</flux:button>
    </div>

    <div class="max-w-sm">
        <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" :placeholder="__('Cari nama, kode, atau merek...')" />
    </div>

    <x-card class="overflow-hidden p-0">
        @if ($products->isEmpty())
            <x-empty-state
                icon="cube"
                :title="__('Belum ada produk')"
                :description="__('Produk yang ditambahkan akan muncul di sini beserta QR-nya.')"
            />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-180 text-left text-sm">
                    <thead>
                        <tr class="border-b border-zinc-200 text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                            <th class="px-6 py-3 font-semibold">{{ __('Kode') }}</th>
                            <th class="px-6 py-3 font-semibold">{{ __('Nama') }}</th>
                            <th class="px-6 py-3 font-semibold">{{ __('Merek') }}</th>
                            <th class="px-6 py-3 font-semibold">{{ __('Garansi s/d') }}</th>
                            <th class="px-6 py-3 font-semibold">{{ __('Status Garansi') }}</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr class="border-b border-zinc-100 last:border-0 dark:border-zinc-800">
                                <td class="px-6 py-3 font-mono text-[13px]">{{ $product->code }}</td>
                                <td class="px-6 py-3 font-medium">{{ $product->name }}</td>
                                <td class="px-6 py-3">{{ $product->brand ?? '-' }}</td>
                                <td class="px-6 py-3 tabular-nums">{{ $product->warrantyEndsAt()->format('d M Y') }}</td>
                                <td class="px-6 py-3">
                                    @if ($product->warrantyIsActive())
                                        <span class="inline-flex items-center rounded-full bg-status-done-bg px-2.5 py-1 text-xs font-semibold text-status-done-fg">{{ __('Aktif') }}</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-red-700 px-2.5 py-1 text-xs font-semibold text-white">{{ __('Habis') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <flux:button size="sm" :href="route('admin.products.show', $product)" wire:navigate>{{ __('Detail') }}</flux:button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4">{{ $products->links() }}</div>
        @endif
    </x-card>
</div>
