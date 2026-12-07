<div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-4">
    <flux:heading size="xl">{{ __('Antrean Saya') }}</flux:heading>

    @if (session('status'))
        <p class="rounded-md bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950 dark:text-green-300">{{ session('status') }}</p>
    @endif
    @if (session('error'))
        <p class="rounded-md bg-red-50 px-3 py-2 text-sm font-medium text-red-800 dark:bg-red-950 dark:text-red-300">{{ session('error') }}</p>
    @endif

    <x-card title="Scan QR Produk">
        <form wire:submit="scanQr" class="flex flex-col gap-3">
            <flux:input wire:model="scan" :placeholder="__('Tempel hasil scan / link QR di sini')" autocomplete="off" />
            <x-technician-button type="submit" variant="secondary">{{ __('Buka Service dari QR') }}</x-technician-button>
        </form>
    </x-card>

    <x-card title="Sedang Saya Kerjakan">
        @if ($mine->isEmpty())
            <x-empty-state icon="wrench-screwdriver" :title="__('Belum ada yang dikerjakan')" :description="__('Ambil pekerjaan dari antrean di bawah, yang paling atas adalah giliran berikutnya.')" />
        @else
            <ul class="flex flex-col gap-4">
                @foreach ($mine as $service)
                    <li class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                        <div class="flex items-center gap-4">
                            <x-queue-number :number="$service->queue_number" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold">{{ $service->product->name }}</p>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $service->customer->name }} &middot; {{ $service->product->code }}</p>
                            </div>
                            <x-status-badge :status="$service->status" />
                        </div>
                        <div class="mt-3 flex flex-col gap-2">
                            @if ($service->status->value === 'progress')
                                <x-technician-button variant="secondary" wire:click="hold({{ $service->id }})">{{ __('Tahan Dulu') }}</x-technician-button>
                                <x-technician-button wire:click="finish({{ $service->id }})" wire:confirm="{{ __('Tandai service ini selesai dikerjakan?') }}">{{ __('Selesai') }}</x-technician-button>
                            @else
                                <x-technician-button wire:click="resume({{ $service->id }})">{{ __('Lanjutkan') }}</x-technician-button>
                                <x-technician-button variant="secondary" wire:click="finish({{ $service->id }})" wire:confirm="{{ __('Tandai service ini selesai dikerjakan?') }}">{{ __('Selesai') }}</x-technician-button>
                            @endif
                            <flux:button :href="route('teknisi.work', $service)" wire:navigate>{{ __('Buka Layar Kerja') }}</flux:button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>

    <x-card title="Antrean Menunggu (FCFS)">
        @if ($waiting->isEmpty())
            <x-empty-state icon="queue-list" :title="__('Antrean kosong')" :description="__('Belum ada barang yang menunggu dikerjakan.')" />
        @else
            <ul class="flex flex-col gap-4">
                @foreach ($waiting as $service)
                    <li class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                        <div class="flex items-center gap-4">
                            <x-queue-number :number="$service->queue_number" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold">{{ $service->product->name }}</p>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $service->customer->name }} &middot; {{ __('diterima :waktu', ['waktu' => $service->received_at->format('H:i')]) }}</p>
                                <p class="mt-1 line-clamp-2 text-sm text-zinc-600 dark:text-zinc-400">{{ $service->claim->issue_description ?? '' }}</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <x-technician-button wire:click="start({{ $service->id }})">{{ __('Mulai Kerjakan') }}</x-technician-button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>

    @if ($others->isNotEmpty())
        <x-card title="Dikerjakan Teknisi Lain">
            <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                @foreach ($others as $service)
                    <li class="flex items-center gap-4 py-3">
                        <x-queue-number :number="$service->queue_number" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $service->product->name }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $service->technician?->name ?? __('Belum ada teknisi') }}</p>
                        </div>
                        <x-status-badge :status="$service->status" />
                    </li>
                @endforeach
            </ul>
        </x-card>
    @endif
</div>
