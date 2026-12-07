<div class="flex w-full flex-1 flex-col gap-4">
    <flux:heading size="xl">{{ __('Riwayat Service') }}</flux:heading>

    <div class="flex flex-wrap items-end gap-3">
        <div class="min-w-56 flex-1">
            <flux:input wire:model.live.debounce.300ms="search" :placeholder="__('Cari produk, kode, nama customer, atau no. HP...')" icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="status" class="w-48">
            <option value="">{{ __('Semua Status') }}</option>
            @foreach ($statuses as $case)
                <option value="{{ $case->value }}">{{ $case->label() }}</option>
            @endforeach
        </flux:select>
    </div>

    <x-card>
        @if ($services->isEmpty())
            <x-empty-state
                icon="clock"
                :title="__('Tidak ada service yang cocok')"
                :description="__('Coba ubah kata kunci atau filter status.')"
            />
        @else
            <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                @foreach ($services as $service)
                    <li class="flex flex-wrap items-center gap-4 py-3">
                        @if ($service->queue_number)
                            <x-queue-number :number="$service->queue_number" />
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $service->product->name }} <span class="font-mono text-xs text-zinc-500 dark:text-zinc-400">{{ $service->product->code }}</span></p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $service->customer->name }} &middot; {{ $service->customer->phone }}
                                @if ($service->technician)
                                    &middot; {{ __('teknisi: :nama', ['nama' => $service->technician->name]) }}
                                @endif
                                &middot; {{ __('dibuat :waktu', ['waktu' => $service->created_at->format('d M Y')]) }}
                                @if ($service->picked_at)
                                    &middot; {{ $service->pickup_method === 'ekspedisi' ? __('dikirim') : __('diambil') }} {{ $service->picked_at->format('d M Y') }}
                                @endif
                            </p>
                        </div>
                        <x-status-badge :status="$service->status" />
                        <flux:button size="sm" :href="route('admin.services.show', $service)" wire:navigate>{{ __('Detail') }}</flux:button>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4">{{ $services->links() }}</div>
        @endif
    </x-card>
</div>
