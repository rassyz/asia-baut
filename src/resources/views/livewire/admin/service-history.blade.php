<div>
    <div class="flex flex-wrap items-center gap-3">
        <div class="min-w-52">
            <h1 class="text-headline-lg font-bold">{{ __('Riwayat') }}</h1>
            <p class="mt-0.5 text-body-md text-on-surface-variant">{{ __('Semua service beserta status terakhirnya.') }}</p>
        </div>
    </div>

    <section class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4" aria-label="{{ __('Statistik riwayat') }}">
        <div class="card flex items-center gap-4 p-5">
            <span class="icon-box ib-green-tint size-12 shrink-0 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">check_circle</span></span>
            <span><span class="block text-body-sm text-on-surface-variant">{{ __('Tuntas Bulan Ini') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['tuntas_bulan_ini'] }}</span></span>
        </div>
        <div class="card flex items-center gap-4 p-5">
            <span class="icon-box ib-orange-tint size-12 shrink-0 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">fact_check</span></span>
            <span><span class="block text-body-sm text-on-surface-variant">{{ __('Total Service') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['total_service'] }}</span></span>
        </div>
        <div class="card flex items-center gap-4 p-5">
            <span class="icon-box ib-amber-tint size-12 shrink-0 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">schedule</span></span>
            <span><span class="block text-body-sm text-on-surface-variant">{{ __('Rata-rata Pengerjaan') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['rata_rata_hari'] !== null ? number_format($stats['rata_rata_hari'], 1, ',', '.').' '.__('hari') : '—' }}</span></span>
        </div>
        <div class="card flex items-center gap-4 p-5">
            <span class="icon-box ib-dark size-12 shrink-0 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">local_shipping</span></span>
            <span><span class="block text-body-sm text-on-surface-variant">{{ __('Toko / Ekspedisi') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['diambil_toko'] }} / {{ $stats['dikirim_ekspedisi'] }}</span></span>
        </div>
    </section>

    <section class="card mt-6 p-6" aria-label="{{ __('Riwayat service') }}">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="text-title-md font-semibold">{{ __('Riwayat Service') }}</h2>
            <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count service', ['count' => $services->total()]) }}</span>
            <div class="flex w-full flex-col gap-3 sm:ml-auto sm:w-auto sm:flex-row sm:items-center">
                <div class="relative w-full sm:w-80">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">search</span>
                    <label class="sr-only" for="cari-riwayat">{{ __('Cari riwayat') }}</label>
                    <input id="cari-riwayat" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari produk, kode, nama customer, atau no. HP...') }}" class="input input-l py-2.5!">
                </div>
                <div class="relative w-full shrink-0 sm:w-56">
                    <label class="sr-only" for="filter-status">{{ __('Filter status') }}</label>
                    <select id="filter-status" wire:model.live="status" class="input appearance-none py-2.5! pr-11">
                        <option value="">{{ __('Semua Status') }}</option>
                        @foreach ($statuses as $case)
                            <option value="{{ $case->value }}">{{ $case->label() }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">expand_more</span>
                </div>
            </div>
        </div>

        @if ($services->isEmpty())
            <div class="py-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-on-surface-variant" aria-hidden="true">history</span>
                <p class="mt-3 font-semibold">{{ __('Tidak ada service yang cocok') }}</p>
                <p class="mx-auto mt-1 max-w-sm text-body-sm text-on-surface-variant">{{ __('Coba ubah kata kunci atau filter status.') }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="tbl mt-2 min-w-215">
                    <caption class="sr-only">{{ __('Riwayat semua service') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ __('Nomor Antrean') }}</th>
                            <th scope="col">{{ __('Produk') }}</th>
                            <th scope="col">{{ __('Customer') }}</th>
                            <th scope="col">{{ __('Teknisi') }}</th>
                            <th scope="col">{{ __('Tanggal Masuk') }}</th>
                            <th scope="col">{{ __('Tanggal Selesai') }}</th>
                            <th scope="col">{{ __('Status') }}</th>
                            <th scope="col" class="th-r">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            @php
                                $hp = $service->customer->phone;
                                $hpSamaran = strlen($hp) > 8 ? substr($hp, 0, 4).'••••'.substr($hp, -4) : $hp;
                                $sst = $service->status->value;
                            @endphp
                            <tr>
                                <td data-label="{{ __('Nomor Antrean') }}"><span class="tnum font-bold">{{ $service->queue_number ? str_pad($service->queue_number, 3, '0', STR_PAD_LEFT) : '—' }}</span></td>
                                <td data-label="{{ __('Produk') }}">
                                    <span class="block font-semibold">{{ $service->product->name }}</span>
                                    <span class="block font-mono text-label-md text-on-surface-variant">{{ $service->product->code }}</span>
                                </td>
                                <td data-label="{{ __('Customer') }}">
                                    <span class="block">{{ $service->customer->name }}</span>
                                    <span class="tnum block text-label-md text-on-surface-variant">{{ $hpSamaran }}</span>
                                </td>
                                <td data-label="{{ __('Teknisi') }}"><span class="text-on-surface-variant">{{ $service->technician?->name ?? '-' }}</span></td>
                                <td data-label="{{ __('Tanggal Masuk') }}"><span class="tnum text-on-surface-variant">{{ $service->received_at?->format('d M Y') ?? '—' }}</span></td>
                                <td data-label="{{ __('Tanggal Selesai') }}"><span class="tnum">{{ $service->completed_at?->format('d M Y') ?? '—' }}</span></td>
                                <td data-label="{{ __('Status') }}">
                                    <span class="badge {{ match($sst) { 'progress' => 'badge-progress', 'on_hold' => 'badge-onhold', 'done' => 'badge-done', 'picked' => 'badge-picked', default => 'badge-waiting' } }}"><span class="dot"></span>{{ $service->status->label() }}</span>
                                    @if ($sst === 'picked')
                                        <span class="mt-1 flex"><span class="badge" style="background:var(--color-surface-elevated);border:1px solid var(--color-outline-variant);color:var(--color-on-surface)"><span class="dot" style="background:{{ $service->pickup_method === 'ekspedisi' ? 'var(--color-amber)' : 'var(--color-success)' }}"></span>{{ $service->pickup_method === 'ekspedisi' ? __('Ekspedisi') : __('Diambil di Toko') }}</span></span>
                                    @endif
                                </td>
                                <td data-label="{{ __('Aksi') }}" class="td-r"><a href="{{ route('admin.services.show', $service) }}" wire:navigate class="btn btn-dark btn-sm">{{ __('Detail') }}</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $services->links('pagination.asia-baut') }}</div>
        @endif
    </section>
</div>
