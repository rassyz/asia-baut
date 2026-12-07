<div class="flex w-full flex-1 flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:heading size="xl">{{ __('Service #:id', ['id' => $service->id]) }}</flux:heading>
        <flux:button :href="route('admin.services.index')" wire:navigate>{{ __('Kembali ke Antrean') }}</flux:button>
    </div>

    @if (session('status'))
        <p class="rounded-md bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950 dark:text-green-300">{{ session('status') }}</p>
    @endif

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="flex flex-col gap-4">
            <x-card title="Produk & Customer">
                <dl class="flex flex-col gap-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Produk') }}</dt>
                        <dd class="text-right font-medium">{{ $service->product->name }} <span class="font-mono text-xs text-zinc-500">{{ $service->product->code }}</span></dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Customer') }}</dt>
                        <dd class="text-right font-medium">{{ $service->customer->name }}<br><span class="text-xs text-zinc-500">{{ $service->customer->phone }}</span></dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Keluhan') }}</dt>
                        <dd class="text-right font-medium">{{ $service->claim->issue_description }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Teknisi') }}</dt>
                        <dd class="font-medium">{{ $service->technician?->name ?? __('Belum ada') }}</dd>
                    </div>
                </dl>
                <div class="mt-4 flex gap-3">
                    <flux:button size="sm" :href="route('admin.products.show', $service->product)" wire:navigate>{{ __('Detail Produk') }}</flux:button>
                    <flux:button size="sm" :href="route('admin.claims.show', $service->claim)" wire:navigate>{{ __('Detail Klaim') }}</flux:button>
                </div>
            </x-card>

            <x-card title="Status & Antrean">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Status saat ini') }}</p>
                        <div class="mt-1"><x-status-badge :status="$service->status" /></div>
                        <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">
                            @if ($service->received_at)
                                {{ __('Diterima di toko: :waktu', ['waktu' => $service->received_at->format('d M Y H:i')]) }}
                            @else
                                {{ __('Barang belum diterima di toko.') }}
                            @endif
                        </p>
                        @if ($service->completed_at)
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Selesai dikerjakan: :waktu', ['waktu' => $service->completed_at->format('d M Y H:i')]) }}</p>
                        @endif
                        @if ($service->picked_at)
                            <p class="mt-1 text-sm font-medium text-zinc-700 dark:text-zinc-300">
                                {{ $service->pickup_method === 'ekspedisi'
                                    ? __('Dikirim via ekspedisi: :waktu', ['waktu' => $service->picked_at->format('d M Y H:i')])
                                    : __('Diambil di toko: :waktu', ['waktu' => $service->picked_at->format('d M Y H:i')]) }}
                            </p>
                        @endif
                    </div>
                    @if ($service->queue_number)
                        <x-queue-number :number="$service->queue_number" />
                    @endif
                </div>

                @if ($service->received_at === null)
                    <div class="mt-5">
                        <flux:button variant="primary" wire:click="receive" wire:confirm="{{ __('Barang fisiknya sudah diterima di toko? Nomor antrean akan diberikan sekarang.') }}" class="w-full">
                            {{ __('Terima Barang — Masukkan Antrean') }}
                        </flux:button>
                    </div>
                @endif
            </x-card>

            @if ($service->status->value === 'done')
                <x-card title="Serah Terima ke Customer">
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Service sudah selesai dikerjakan. Catat bagaimana barang kembali ke customer:') }}</p>
                    <div class="mt-4 flex flex-col gap-2">
                        <flux:button variant="primary" wire:click="markPicked('toko')" wire:confirm="{{ __('Customer mengambil barangnya langsung di toko sekarang?') }}" class="w-full">
                            {{ __('Diambil di Toko') }}
                        </flux:button>
                        <flux:button wire:click="markPicked('ekspedisi')" wire:confirm="{{ __('Barang dikirim ke customer via ekspedisi?') }}" class="w-full">
                            {{ __('Dikirim via Ekspedisi') }}
                        </flux:button>
                    </div>
                </x-card>
            @endif

            @if (! empty($proxyTargets))
                <x-card title="Ubah Status atas Nama Teknisi (Proxy)">
                    <div class="flex flex-col gap-3">
                        <flux:select wire:model="proxyTechnicianId" :label="__('Teknisi yang diwakilkan')">
                            <option value="">{{ __('— Pilih teknisi —') }}</option>
                            @foreach ($technicians as $technician)
                                <option value="{{ $technician->id }}">{{ $technician->name }}</option>
                            @endforeach
                        </flux:select>
                        @error('proxyTechnicianId') <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        <flux:textarea wire:model="proxyNotes" rows="2" :label="__('Catatan (opsional)')" />
                        <div class="flex flex-wrap gap-2">
                            @foreach ($proxyTargets as $target)
                                <flux:button variant="primary" wire:click="proxyTransition('{{ $target->value }}')">
                                    {{ $target->label() }}
                                </flux:button>
                            @endforeach
                        </div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Aksi ini tercatat di riwayat sebagai Anda yang menekan, atas nama teknisi yang dipilih.') }}</p>
                    </div>
                </x-card>
            @endif
        </div>

        <x-card title="Riwayat Status">
            @if ($service->statusHistories->isEmpty())
                <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Belum ada riwayat. Riwayat mulai tercatat sejak barang diterima.') }}</p>
            @else
                <ul class="flex flex-col gap-4">
                    @foreach ($service->statusHistories->sortByDesc('created_at') as $history)
                        <li class="flex gap-3">
                            <div class="mt-1 size-2 shrink-0 rounded-full bg-brand"></div>
                            <div class="text-sm">
                                <p>
                                    @if ($history->from_status)
                                        <x-status-badge :status="$history->from_status" />
                                        <span class="mx-1 text-zinc-400">&rarr;</span>
                                    @endif
                                    <x-status-badge :status="$history->to_status" />
                                </p>
                                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                                    {{ $history->created_at->format('d M Y H:i') }} &middot; {{ __('oleh :nama', ['nama' => $history->changer->name]) }}
                                    @if ($history->onBehalfOf)
                                        {{ __('atas nama :nama', ['nama' => $history->onBehalfOf->name]) }}
                                    @endif
                                </p>
                                @if ($history->notes)
                                    <p class="mt-1 text-zinc-700 dark:text-zinc-300">{{ $history->notes }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </div>
</div>
