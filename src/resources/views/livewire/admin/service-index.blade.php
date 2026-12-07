<div class="flex w-full flex-1 flex-col gap-4">
    <flux:heading size="xl">{{ __('Antrean Service') }}</flux:heading>

    @if (session('status'))
        <p class="rounded-md bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950 dark:text-green-300">{{ session('status') }}</p>
    @endif

    <x-card title="Menunggu Penerimaan Barang">
        @if ($awaiting->isEmpty())
            <x-empty-state
                icon="inbox"
                :title="__('Tidak ada yang menunggu')"
                :description="__('Semua klaim yang disetujui barangnya sudah diterima, atau belum ada klaim yang disetujui.')"
            />
        @else
            <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                @foreach ($awaiting as $service)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div>
                            <p class="font-medium">{{ $service->product->name }} <span class="font-mono text-xs text-zinc-500 dark:text-zinc-400">{{ $service->product->code }}</span></p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $service->customer->name }} &middot; {{ __('klaim disetujui :waktu', ['waktu' => $service->created_at->format('d M Y H:i')]) }}
                            </p>
                        </div>
                        <flux:button variant="primary" size="sm" wire:click="receive({{ $service->id }})" wire:confirm="{{ __('Barang fisiknya sudah diterima di toko? Nomor antrean akan diberikan sekarang.') }}">
                            {{ __('Terima Barang') }}
                        </flux:button>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>

    <x-card title="Antrean Berjalan (FCFS)">
        @if ($queue->isEmpty())
            <x-empty-state
                icon="queue-list"
                :title="__('Antrean kosong')"
                :description="__('Belum ada barang yang diterima. Antrean urut dari waktu penerimaan barang, yang pertama diterima yang pertama dilayani.')"
            />
        @else
            <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                @foreach ($queue as $service)
                    <li class="flex items-center gap-4 py-3">
                        <x-queue-number :number="$service->queue_number" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $service->product->name }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $service->customer->name }} &middot; {{ __('diterima :waktu', ['waktu' => $service->received_at->format('H:i')]) }}
                                @if ($service->technician)
                                    &middot; {{ __('teknisi: :nama', ['nama' => $service->technician->name]) }}
                                @endif
                            </p>
                        </div>
                        <x-status-badge :status="$service->status" />
                        <flux:button size="sm" :href="route('admin.services.show', $service)" wire:navigate>{{ __('Detail') }}</flux:button>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>

    @if ($awaitingPickup->isNotEmpty())
        <x-card title="Menunggu Pengambilan">
            <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                @foreach ($awaitingPickup as $service)
                    <li class="flex items-center gap-4 py-3">
                        <x-queue-number :number="$service->queue_number" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $service->product->name }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $service->customer->name }} &middot; {{ __('selesai :waktu', ['waktu' => $service->completed_at?->format('d M Y H:i')]) }}
                            </p>
                        </div>
                        <x-status-badge :status="$service->status" />
                        <flux:button size="sm" :href="route('admin.services.show', $service)" wire:navigate>{{ __('Serah Terima') }}</flux:button>
                    </li>
                @endforeach
            </ul>
        </x-card>
    @endif

    @if ($doneToday->isNotEmpty())
        <x-card title="Selesai Hari Ini">
            <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                @foreach ($doneToday as $service)
                    <li class="flex items-center gap-4 py-3">
                        <x-queue-number :number="$service->queue_number" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $service->product->name }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $service->customer->name }}</p>
                        </div>
                        <x-status-badge :status="$service->status" />
                        <flux:button size="sm" :href="route('admin.services.show', $service)" wire:navigate>{{ __('Detail') }}</flux:button>
                    </li>
                @endforeach
            </ul>
        </x-card>
    @endif
</div>
