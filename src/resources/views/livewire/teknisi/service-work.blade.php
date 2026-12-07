<div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-4">
    <div class="flex items-center justify-between gap-3">
        <flux:heading size="xl">{{ __('Pengerjaan Service') }}</flux:heading>
        <flux:button :href="route('teknisi.queue')" wire:navigate>{{ __('Antrean') }}</flux:button>
    </div>

    @if (session('status'))
        <p class="rounded-md bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950 dark:text-green-300">{{ session('status') }}</p>
    @endif

    <x-card>
        <div class="flex items-center gap-4">
            <x-queue-number :number="$service->queue_number" />
            <div class="min-w-0 flex-1">
                <p class="truncate text-lg font-semibold">{{ $service->product->name }}</p>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $service->product->code }} &middot; {{ $service->customer->name }}</p>
            </div>
            <x-status-badge :status="$service->status" />
        </div>
        <div class="mt-4">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ __('Keluhan') }}</p>
            <p class="mt-1">{{ $service->claim->issue_description }}</p>
        </div>
        @if ($service->technician)
            <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Teknisi: :nama', ['nama' => $service->technician->name]) }}</p>
        @endif
    </x-card>

    @if ($takenByOther)
        <p class="rounded-md bg-amber-50 px-3 py-2 text-sm font-medium text-amber-800 dark:bg-amber-950 dark:text-amber-300">
            {{ __('Service ini sedang ditangani teknisi lain. Statusnya tidak bisa diubah dari akun Anda.') }}
        </p>
    @elseif ($service->status->value === 'done')
        <p class="rounded-md bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950 dark:text-green-300">
            {{ __('Service ini sudah selesai dikerjakan. Pengambilan barang diatur oleh Admin.') }}
        </p>
    @else
        <x-card title="Aksi">
            <div class="flex flex-col gap-3">
                <flux:textarea wire:model="notes" rows="2" :label="__('Catatan (opsional)')" :placeholder="__('mis. menunggu sparepart, baut diganti, dst.')" />
                @switch($service->status->value)
                    @case('waiting')
                        <x-technician-button wire:click="start">{{ __('Mulai Kerjakan') }}</x-technician-button>
                        @break
                    @case('progress')
                        <x-technician-button variant="secondary" wire:click="hold">{{ __('Tahan Dulu') }}</x-technician-button>
                        <x-technician-button wire:click="finish" wire:confirm="{{ __('Tandai service ini selesai dikerjakan?') }}">{{ __('Selesai') }}</x-technician-button>
                        @break
                    @case('on_hold')
                        <x-technician-button wire:click="resume">{{ __('Lanjutkan') }}</x-technician-button>
                        <x-technician-button variant="secondary" wire:click="finish" wire:confirm="{{ __('Tandai service ini selesai dikerjakan?') }}">{{ __('Selesai') }}</x-technician-button>
                        @break
                @endswitch
            </div>
        </x-card>
    @endif
</div>
