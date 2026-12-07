<div class="flex w-full flex-1 flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:heading size="xl">{{ __('Klaim Garansi') }}</flux:heading>
        @if ($pendingCount > 0)
            <flux:badge color="amber">{{ __(':count menunggu validasi', ['count' => $pendingCount]) }}</flux:badge>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @foreach (['menunggu' => __('Menunggu'), 'disetujui' => __('Disetujui'), 'ditolak' => __('Ditolak'), 'semua' => __('Semua')] as $value => $label)
            <flux:button size="sm" :variant="$filter === $value ? 'primary' : 'ghost'" wire:click="setFilter('{{ $value }}')">{{ $label }}</flux:button>
        @endforeach
    </div>

    <div class="max-w-sm">
        <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" :placeholder="__('Cari customer, HP, produk, kode...')" />
    </div>

    <x-card class="overflow-hidden p-0">
        @if ($claims->isEmpty())
            <x-empty-state
                icon="clipboard-document-check"
                :title="__('Tidak ada klaim')"
                :description="__('Belum ada klaim pada filter ini. Klaim baru dari customer akan muncul di sini.')"
            />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-190 text-left text-sm">
                    <thead>
                        <tr class="border-b border-zinc-200 text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                            <th class="px-6 py-3 font-semibold">{{ __('Tanggal') }}</th>
                            <th class="px-6 py-3 font-semibold">{{ __('Customer') }}</th>
                            <th class="px-6 py-3 font-semibold">{{ __('Produk') }}</th>
                            <th class="px-6 py-3 font-semibold">{{ __('Keluhan') }}</th>
                            <th class="px-6 py-3 font-semibold">{{ __('Status') }}</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($claims as $claim)
                            <tr class="border-b border-zinc-100 last:border-0 dark:border-zinc-800">
                                <td class="px-6 py-3 whitespace-nowrap tabular-nums">{{ $claim->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-3">
                                    <div class="font-medium">{{ $claim->customer->name }}</div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $claim->customer->phone }}</div>
                                </td>
                                <td class="px-6 py-3">
                                    <div class="font-medium">{{ $claim->product->name }}</div>
                                    <div class="font-mono text-xs text-zinc-500 dark:text-zinc-400">{{ $claim->product->code }}</div>
                                </td>
                                <td class="px-6 py-3 max-w-56 truncate">{{ $claim->issue_description }}</td>
                                <td class="px-6 py-3"><x-status-badge :status="$claim->status" /></td>
                                <td class="px-6 py-3 text-right">
                                    <flux:button size="sm" :href="route('admin.claims.show', $claim)" wire:navigate>{{ __('Periksa') }}</flux:button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4">{{ $claims->links() }}</div>
        @endif
    </x-card>
</div>
