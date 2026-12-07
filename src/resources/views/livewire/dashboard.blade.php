<div class="flex w-full flex-1 flex-col gap-4">
    <div>
        <flux:heading size="xl">{{ __('Halo, :nama', ['nama' => $user->name]) }}</flux:heading>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
            {{ $user->isAdmin() ? __('Ringkasan operasional CV. Asia Baut hari ini.') : __('Ringkasan pekerjaan Anda hari ini.') }}
        </p>
    </div>

    @if ($user->isAdmin())
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
            @foreach ([
                ['label' => __('Klaim Menunggu Validasi'), 'value' => $stats['klaim_menunggu'], 'href' => route('admin.claims.index')],
                ['label' => __('Menunggu Penerimaan Barang'), 'value' => $stats['menunggu_penerimaan'], 'href' => route('admin.services.index')],
                ['label' => __('Dalam Antrean & Pengerjaan'), 'value' => $stats['dalam_antrean'], 'href' => route('admin.services.index')],
                ['label' => __('Menunggu Pengambilan'), 'value' => $stats['menunggu_pengambilan'], 'href' => route('admin.services.index')],
                ['label' => __('Tuntas Bulan Ini'), 'value' => $stats['tuntas_bulan_ini'], 'href' => route('admin.history')],
                ['label' => __('Total Produk Terdaftar'), 'value' => $stats['total_produk'], 'href' => route('admin.products.index')],
            ] as $card)
                <a href="{{ $card['href'] }}" wire:navigate class="rounded-xl border border-zinc-200 bg-white p-4 transition hover:border-brand dark:border-zinc-700 dark:bg-zinc-900">
                    <p class="text-3xl font-bold tabular-nums">{{ $card['value'] }}</p>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $card['label'] }}</p>
                </a>
            @endforeach
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <x-card title="Klaim Menunggu Validasi">
                @if ($pendingClaims->isEmpty())
                    <x-empty-state icon="clipboard-document-check" :title="__('Tidak ada klaim menunggu')" :description="__('Semua klaim sudah divalidasi.')" />
                @else
                    <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($pendingClaims as $claim)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="truncate font-medium">{{ $claim->product->name }}</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $claim->customer->name }} &middot; {{ $claim->created_at->format('d M Y H:i') }}</p>
                                </div>
                                <flux:button size="sm" :href="route('admin.claims.show', $claim)" wire:navigate>{{ __('Periksa') }}</flux:button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>

            <x-card title="Antrean Berjalan">
                @if ($queueNow->isEmpty())
                    <x-empty-state icon="queue-list" :title="__('Antrean kosong')" :description="__('Tidak ada service yang sedang berjalan.')" />
                @else
                    <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($queueNow as $service)
                            <li class="flex items-center gap-4 py-3">
                                <x-queue-number :number="$service->queue_number" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium">{{ $service->product->name }}</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $service->customer->name }}</p>
                                </div>
                                <x-status-badge :status="$service->status" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @foreach ([
                ['label' => __('Sedang Saya Kerjakan'), 'value' => $stats['sedang_saya_kerjakan']],
                ['label' => __('Antrean Menunggu'), 'value' => $stats['antrean_menunggu']],
                ['label' => __('Selesai oleh Saya Bulan Ini'), 'value' => $stats['selesai_oleh_saya_bulan_ini']],
            ] as $card)
                <a href="{{ route('teknisi.queue') }}" wire:navigate class="rounded-xl border border-zinc-200 bg-white p-4 transition hover:border-brand dark:border-zinc-700 dark:bg-zinc-900">
                    <p class="text-3xl font-bold tabular-nums">{{ $card['value'] }}</p>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $card['label'] }}</p>
                </a>
            @endforeach
        </div>

        <x-card title="Sedang Saya Kerjakan">
            @if ($myWork->isEmpty())
                <x-empty-state icon="wrench-screwdriver" :title="__('Belum ada pekerjaan aktif')" :description="__('Ambil pekerjaan berikutnya dari antrean.')" />
            @else
                <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($myWork as $service)
                        <li class="flex items-center gap-4 py-3">
                            <x-queue-number :number="$service->queue_number" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-medium">{{ $service->product->name }}</p>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $service->customer->name }}</p>
                            </div>
                            <x-status-badge :status="$service->status" />
                            <flux:button size="sm" :href="route('teknisi.work', $service)" wire:navigate>{{ __('Buka') }}</flux:button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

        @if ($nextInQueue)
            <x-card title="Giliran Berikutnya">
                <div class="flex items-center gap-4">
                    <x-queue-number :number="$nextInQueue->queue_number" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium">{{ $nextInQueue->product->name }}</p>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $nextInQueue->customer->name }} &middot; {{ __('diterima :waktu', ['waktu' => $nextInQueue->received_at->format('H:i')]) }}</p>
                    </div>
                    <flux:button variant="primary" :href="route('teknisi.queue')" wire:navigate>{{ __('Ke Antrean') }}</flux:button>
                </div>
            </x-card>
        @endif
    @endif
</div>
