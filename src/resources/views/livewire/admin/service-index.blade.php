<div>
    @php
        $badgeService = fn ($st) => match ($st) {
            'progress' => 'badge-progress',
            'on_hold' => 'badge-onhold',
            'done' => 'badge-done',
            'picked' => 'badge-picked',
            default => 'badge-waiting',
        };
    @endphp

    <div class="flex flex-wrap items-center gap-3">
        <div class="min-w-52">
            <h1 class="text-headline-lg font-bold">{{ __('Antrean') }}</h1>
            <p class="mt-0.5 text-body-md text-on-surface-variant">{{ __('Antrean FCFS — urutan dihitung sejak barang diterima fisik di toko.') }}</p>
        </div>
    </div>

    <x-flash-toast />

    @if ($berjalan)
        <div class="mt-6 grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <section class="card-brand-border flex flex-wrap items-center gap-6 p-6" aria-label="{{ __('Antrean berjalan') }}">
                <div class="rounded-2xl bg-primary-container px-6 py-4 text-center">
                    <p class="text-label-md text-on-primary-container">{{ __('Antrean Berjalan') }}</p>
                    <p class="tnum mt-1 text-[40px] font-bold leading-none text-amber">{{ str_pad($berjalan->queue_number, 3, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="min-w-52">
                    <span class="badge {{ $badgeService($berjalan->status->value) }}"><span class="dot"></span>{{ $berjalan->status->label() }}</span>
                    <h2 class="mt-2 text-headline-md font-bold">{{ $berjalan->product->name }}</h2>
                    <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-body-sm text-on-surface-variant">
                        <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">person</span>{{ __('Customer:') }} <span class="font-semibold text-on-surface">{{ $berjalan->customer->name }}</span></span>
                        <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">handyman</span>{{ __('Teknisi:') }} <span class="font-semibold text-on-surface">{{ $berjalan->technician?->name ?? __('Belum ada') }}</span></span>
                    </div>
                </div>
                <div class="ml-auto">
                    <a href="{{ route('admin.services.show', $berjalan) }}" wire:navigate class="btn btn-primary">{{ __('Buka Detail') }}</a>
                </div>
            </section>

            <section class="card p-5" aria-label="{{ __('Giliran berikutnya') }}">
                <div class="flex items-center justify-between">
                    <h2 class="text-title-sm font-semibold">{{ __('Giliran Berikutnya') }}</h2>
                    <span class="badge badge-waiting"><span class="dot"></span>{{ __('Menunggu') }}</span>
                </div>
                @if ($berikutnya)
                    <div class="mt-3 flex items-baseline gap-3">
                        <span class="tnum text-[32px] font-bold leading-none text-amber">{{ str_pad($berikutnya->queue_number, 3, '0', STR_PAD_LEFT) }}</span>
                        <span class="font-semibold">{{ $berikutnya->product->name }}</span>
                    </div>
                    @if ($setelahnya->isNotEmpty())
                        <div class="mt-3 flex flex-col gap-2 border-t border-outline-variant pt-3 text-body-sm">
                            @foreach ($setelahnya as $s)
                                <div class="flex items-center justify-between gap-3">
                                    <span>{{ str_pad($s->queue_number, 3, '0', STR_PAD_LEFT) }} — {{ $s->product->name }}</span>
                                    <span class="text-on-surface-variant">{{ __('Menunggu') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <p class="mt-3 text-body-sm text-on-surface-variant">{{ __('Tidak ada antrean yang menunggu.') }}</p>
                @endif
            </section>
        </div>
    @endif

    <section class="card mt-6 p-6" aria-label="{{ __('Menunggu penerimaan barang') }}">
        <div class="flex items-center gap-3">
            <h2 class="text-title-md font-semibold">{{ __('Menunggu Penerimaan Barang') }}</h2>
            <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ $awaiting->count() }}</span>
        </div>
        @if ($awaiting->isEmpty())
            <p class="mt-4 text-body-md text-on-surface-variant">{{ __('Semua klaim yang disetujui barangnya sudah diterima, atau belum ada klaim yang disetujui.') }}</p>
        @else
            <ul class="mt-2 flex flex-col divide-y divide-outline-variant">
                @foreach ($awaiting as $service)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="font-semibold">{{ $service->product->name }} <span class="font-mono text-label-md font-normal text-on-surface-variant">{{ $service->product->code }}</span></p>
                            <p class="text-body-sm text-on-surface-variant">{{ $service->customer->name }} · {{ __('klaim disetujui :waktu', ['waktu' => $service->created_at->format('d M Y H:i')]) }}</p>
                        </div>
                        <x-confirm-action action="receive" :args="[$service->id]" title="{{ __('Terima Barang?') }}" message="{{ __('Barang fisiknya sudah diterima di toko? Nomor antrean akan diberikan sekarang.') }}" confirm-label="{{ __('Terima Barang') }}" icon="inventory_2" class="btn btn-primary btn-sm">{{ __('Terima Barang') }}</x-confirm-action>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="card mt-6 p-6" aria-label="{{ __('Antrean berjalan') }}">
        <div class="flex items-center gap-3">
            <h2 class="text-title-md font-semibold">{{ __('Daftar Antrean') }}</h2>
            <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count dalam antrean', ['count' => $queue->total()]) }}</span>
        </div>
        @if ($queue->isEmpty())
            <p class="mt-4 text-body-md text-on-surface-variant">{{ __('Belum ada barang yang diterima. Antrean urut dari waktu penerimaan barang — yang pertama diterima, yang pertama dilayani.') }}</p>
        @else
            <div class="overflow-x-auto">
                <table class="tbl mt-2 min-w-190">
                    <caption class="sr-only">{{ __('Daftar antrean service berjalan urut FCFS') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ __('Nomor') }}</th>
                            <th scope="col">{{ __('Produk') }}</th>
                            <th scope="col">{{ __('Customer') }}</th>
                            <th scope="col">{{ __('Diterima') }}</th>
                            <th scope="col">{{ __('Teknisi') }}</th>
                            <th scope="col">{{ __('Status') }}</th>
                            <th scope="col" class="th-r">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($queue as $service)
                            <tr>
                                <td data-label="{{ __('Nomor') }}"><span class="tnum text-[17px] font-bold {{ $service->status->value === 'progress' ? 'text-amber' : '' }}">{{ str_pad($service->queue_number, 3, '0', STR_PAD_LEFT) }}</span></td>
                                <td data-label="{{ __('Produk') }}"><span class="font-semibold">{{ $service->product->name }}</span></td>
                                <td data-label="{{ __('Customer') }}"><span class="text-on-surface-variant">{{ $service->customer->name }}</span></td>
                                <td data-label="{{ __('Diterima') }}"><span class="tnum text-on-surface-variant">{{ $service->received_at->format('d M, H.i') }}</span></td>
                                <td data-label="{{ __('Teknisi') }}">{{ $service->technician?->name ?? '-' }}</td>
                                <td data-label="{{ __('Status') }}"><span class="badge {{ $badgeService($service->status->value) }}"><span class="dot"></span>{{ $service->status->label() }}</span></td>
                                <td data-label="{{ __('Aksi') }}" class="td-r"><a href="{{ route('admin.services.show', $service) }}" wire:navigate class="btn btn-dark btn-detail btn-sm">{{ __('Detail →') }}</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($queue->hasPages())
                <div class="mt-5">{{ $queue->links('pagination.asia-baut') }}</div>
            @endif
        @endif
    </section>

    @if ($awaitingPickup->isNotEmpty())
        <section class="card-promo mt-6 px-5 py-4" style="border-left:4px solid var(--color-primary)" aria-label="{{ __('Menunggu pengambilan') }}">
            <div class="flex flex-wrap items-center gap-3">
                <span class="material-symbols-outlined text-[20px] text-amber" aria-hidden="true">notifications</span>
                <p class="text-body-md"><span class="font-semibold">{{ __('Siap Diambil') }}</span> — {{ __(':count barang menunggu diambil customer di toko.', ['count' => $awaitingPickup->count()]) }}</p>
            </div>
            <ul class="mt-3 flex flex-col divide-y divide-outline-variant">
                @foreach ($awaitingPickup as $service)
                    <li class="flex flex-wrap items-center gap-4 py-3">
                        <span class="tnum text-[17px] font-bold">{{ str_pad($service->queue_number, 3, '0', STR_PAD_LEFT) }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-semibold">{{ $service->product->name }}</span>
                            <span class="block text-body-sm text-on-surface-variant">{{ $service->customer->name }} · {{ __('selesai :waktu', ['waktu' => $service->completed_at?->format('d M Y H:i')]) }}</span>
                        </span>
                        <span class="badge badge-done"><span class="dot"></span>{{ $service->status->label() }}</span>
                        <a href="{{ route('admin.services.show', $service) }}" wire:navigate class="btn btn-outline-brand-thin">{{ __('Serah Terima') }}</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($doneToday->isNotEmpty())
        <section class="card mt-6 p-6" aria-label="{{ __('Selesai hari ini') }}">
            <h2 class="text-title-md font-semibold">{{ __('Selesai Hari Ini') }}</h2>
            <ul class="mt-2 flex flex-col divide-y divide-outline-variant">
                @foreach ($doneToday as $service)
                    <li class="flex flex-wrap items-center gap-4 py-3">
                        <span class="tnum text-[17px] font-bold text-on-surface-variant">{{ str_pad($service->queue_number, 3, '0', STR_PAD_LEFT) }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-semibold">{{ $service->product->name }}</span>
                            <span class="block text-body-sm text-on-surface-variant">{{ $service->customer->name }}</span>
                        </span>
                        <span class="badge {{ $badgeService($service->status->value) }}"><span class="dot"></span>{{ $service->status->label() }}</span>
                        <a href="{{ route('admin.services.show', $service) }}" wire:navigate class="btn btn-dark btn-detail btn-sm">{{ __('Detail →') }}</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
