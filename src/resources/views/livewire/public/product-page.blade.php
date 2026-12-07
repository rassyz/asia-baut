<div class="flex flex-col gap-4">
    <x-card>
        <p class="text-xs font-semibold tracking-widest text-zinc-500 uppercase dark:text-zinc-400">{{ __('Produk Anda') }}</p>
        <h1 class="mt-1 text-xl font-bold">{{ $product->name }}</h1>
        <p class="mt-1 font-mono text-[13px] text-zinc-500 dark:text-zinc-400">{{ $product->code }}@if ($product->brand) &middot; {{ $product->brand }} @endif</p>

        <dl class="mt-5 flex flex-col gap-3 text-sm">
            <div class="flex justify-between gap-4">
                <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Tanggal pembelian') }}</dt>
                <dd class="font-medium tabular-nums">{{ $product->purchase_date->format('d M Y') }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Garansi berakhir') }}</dt>
                <dd class="font-medium tabular-nums">{{ $product->warrantyEndsAt()->format('d M Y') }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4">
                <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Status garansi') }}</dt>
                <dd>
                    @if ($product->warrantyIsActive())
                        <span class="inline-flex items-center rounded-full bg-status-done-bg px-2.5 py-1 text-xs font-semibold text-status-done-fg">{{ __('Aktif') }}</span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-red-700 px-2.5 py-1 text-xs font-semibold text-white">{{ __('Habis') }}</span>
                    @endif
                </dd>
            </div>
            @if ($product->warrantyIsActive())
                <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Sisa masa garansi sekitar :bulan bulan. Klaim garansi dapat diajukan selama masa garansi aktif.', ['bulan' => max(0, (int) now()->diffInMonths($product->warrantyEndsAt()))]) }}</p>
            @endif
        </dl>
    </x-card>

    @if ($activeService)
        <x-card title="Service Berlangsung">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Status saat ini') }}</p>
                    <div class="mt-1"><x-status-badge :status="$activeService->status" /></div>
                    @if ($activeService->received_at)
                        <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">{{ __('Diterima di toko: :waktu', ['waktu' => $activeService->received_at->format('d M Y H:i')]) }}</p>
                    @else
                        <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">{{ __('Barang belum diterima di toko. Antrean dimulai saat barang Anda kami terima.') }}</p>
                    @endif
                </div>
                @if ($activeService->queue_number)
                    <x-queue-number :number="$activeService->queue_number" />
                @endif
            </div>
        </x-card>
    @endif

    @if ($readyService)
        <x-card title="Service Selesai — Siap Diambil">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <div><x-status-badge :status="$readyService->status" /></div>
                    <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                        {{ __('Perbaikan selesai pada :waktu. Silakan ambil barang Anda di toko, atau hubungi kami bila ingin dikirim via ekspedisi.', ['waktu' => $readyService->completed_at?->format('d M Y H:i')]) }}
                    </p>
                </div>
                @if ($readyService->queue_number)
                    <x-queue-number :number="$readyService->queue_number" />
                @endif
            </div>
        </x-card>
    @endif

    <x-card title="Ajukan Klaim Garansi">
        @if ($product->warrantyIsActive())
            <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Produk Anda bermasalah? Ajukan klaim garansi dengan menyiapkan bukti pembelian (nota / invoice) dan video unboxing bila ada.') }}</p>
        @else
            <p class="text-sm font-medium text-red-700 dark:text-red-400">{{ __('Masa garansi produk ini sudah berakhir, sehingga klaim garansi tidak dapat diajukan. Silakan hubungi toko untuk opsi service berbayar.') }}</p>
        @endif
        <a
            href="{{ url('/p/'.$product->qr_token.'/klaim') }}"
            class="mt-4 flex min-h-12 w-full items-center justify-center rounded-md bg-brand px-4 text-sm font-semibold text-white hover:bg-brand-hover"
        >
            {{ __('Ajukan Klaim') }}
        </a>
    </x-card>

    <x-card title="Riwayat Service Produk Ini">
        @if ($services->isEmpty())
            <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Belum ada riwayat service untuk produk ini.') }}</p>
        @else
            <ul class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-800">
                @foreach ($services as $service)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <div>
                            <p class="text-sm font-medium tabular-nums">{{ $service->created_at->format('d M Y') }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                @if ($service->queue_number)
                                    {{ __('Antrean :nomor', ['nomor' => str_pad((string) $service->queue_number, 3, '0', STR_PAD_LEFT)]) }}
                                @else
                                    {{ __('Belum masuk antrean') }}
                                @endif
                            </p>
                        </div>
                        <x-status-badge :status="$service->status" />
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>
</div>
