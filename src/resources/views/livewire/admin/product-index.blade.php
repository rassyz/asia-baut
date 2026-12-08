<div>
    <div class="flex flex-wrap items-center gap-3">
        <div class="min-w-52">
            <h1 class="text-headline-lg font-bold">{{ __('Produk') }}</h1>
            <p class="mt-0.5 text-body-md text-on-surface-variant">{{ __('Kelola produk terdaftar dan QR Code-nya.') }}</p>
        </div>
        <div class="ml-auto flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.products.create') }}" wire:navigate class="btn btn-primary"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>{{ __('Tambah Produk') }}</a>
        </div>
    </div>

    <section class="mt-6 grid grid-cols-1 gap-4 min-[480px]:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Statistik produk') }}">
        <div class="card flex items-center gap-4 p-5">
            <span class="icon-box ib-orange size-12 shrink-0 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">inventory_2</span></span>
            <span><span class="block text-body-sm text-on-surface-variant">{{ __('Total Produk') }}</span><span class="tnum block text-headline-md font-bold">{{ $totalProduk }}</span></span>
        </div>
        <div class="card flex items-center gap-4 p-5">
            <span class="icon-box ib-green-tint size-12 shrink-0 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">verified_user</span></span>
            <span><span class="block text-body-sm text-on-surface-variant">{{ __('Garansi Aktif') }}</span><span class="tnum block text-headline-md font-bold">{{ $garansiAktif }}</span></span>
        </div>
        <div class="card flex items-center gap-4 p-5">
            <span class="icon-box ib-red-tint size-12 shrink-0 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">gpp_bad</span></span>
            <span><span class="block text-body-sm text-on-surface-variant">{{ __('Garansi Habis') }}</span><span class="tnum block text-headline-md font-bold">{{ $garansiHabis }}</span></span>
        </div>
        <div class="card flex items-center gap-4 p-5">
            <span class="icon-box ib-amber-tint size-12 shrink-0 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">power_settings_new</span></span>
            <span><span class="block text-body-sm text-on-surface-variant">{{ __('QR Belum Aktif') }}</span><span class="tnum block text-headline-md font-bold">{{ $belumAktif }}</span></span>
        </div>
    </section>

    <section class="card mt-6 p-6" aria-label="{{ __('Daftar produk') }}">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
            <div class="flex items-center gap-3">
                <h2 class="text-title-md font-semibold">{{ __('Daftar Produk') }}</h2>
                <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count terdaftar', ['count' => $totalProduk]) }}</span>
            </div>
            <div class="relative w-full sm:ml-auto sm:max-w-xs">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">search</span>
                <label class="sr-only" for="cari-produk">{{ __('Cari produk') }}</label>
                <input id="cari-produk" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari nama, kode, atau merek...') }}" class="input input-l py-2.5!">
            </div>
            <div class="relative w-full sm:w-52">
                <label class="sr-only" for="filter-status-qr">{{ __('Filter status QR') }}</label>
                <select id="filter-status-qr" wire:model.live="statusFilter" class="input appearance-none py-2.5! pr-11">
                    <option value="">{{ __('Semua Status QR') }}</option>
                    <option value="aktif">{{ __('QR Aktif') }}</option>
                    <option value="nonaktif">{{ __('QR Belum Aktif') }}</option>
                </select>
                <span class="material-symbols-outlined pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">expand_more</span>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="py-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-on-surface-variant" aria-hidden="true">inventory_2</span>
                <p class="mt-3 font-semibold">{{ __('Belum ada produk') }}</p>
                <p class="mx-auto mt-1 max-w-sm text-body-sm text-on-surface-variant">{{ __('Produk yang ditambahkan akan muncul di sini beserta QR-nya.') }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="tbl mt-2 min-w-205">
                    <caption class="sr-only">{{ __('Daftar produk terdaftar') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ __('Kode Produk') }}</th>
                            <th scope="col">{{ __('Nama Produk') }}</th>
                            <th scope="col">{{ __('Status QR') }}</th>
                            <th scope="col">{{ __('Merek') }}</th>
                            <th scope="col">{{ __('Tanggal Pembelian') }}</th>
                            <th scope="col">{{ __('Garansi') }}</th>
                            <th scope="col">{{ __('Jumlah Service') }}</th>
                            <th scope="col" class="th-r">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td data-label="{{ __('Kode Produk') }}"><span class="font-semibold">{{ $product->code }}</span></td>
                                <td data-label="{{ __('Nama Produk') }}"><span class="font-semibold">{{ $product->name }}</span></td>
                                <td data-label="{{ __('Status QR') }}">
                                    @if ($product->is_active)
                                        <span class="badge badge-disetujui"><span class="dot"></span>{{ __('Aktif') }}</span>
                                    @else
                                        <span class="badge badge-menunggu"><span class="dot"></span>{{ __('Belum Aktif') }}</span>
                                    @endif
                                </td>
                                <td data-label="{{ __('Merek') }}">{{ $product->brand ?? '-' }}</td>
                                <td data-label="{{ __('Tanggal Pembelian') }}"><span class="tnum text-on-surface-variant">{{ $product->purchase_date?->format('d M Y') ?? '—' }}</span></td>
                                <td data-label="{{ __('Garansi') }}">
                                    @if (! $product->is_active)
                                        <span class="badge badge-menunggu"><span class="dot"></span>{{ __('Belum Berjalan') }}</span>
                                        <span class="mt-1 block text-label-md text-on-surface-variant">{{ __('mulai saat QR diaktifkan') }}</span>
                                    @elseif ($product->warrantyIsActive())
                                        <span class="badge badge-aktif"><span class="dot"></span>{{ __('Aktif') }}</span>
                                        <span class="tnum mt-1 block text-label-md text-on-surface-variant">{{ __('s/d :tgl', ['tgl' => $product->warrantyEndsAt()->format('d M Y')]) }}</span>
                                    @else
                                        <span class="badge badge-habis-solid"><span class="dot"></span>{{ __('Habis') }}</span>
                                        <span class="tnum mt-1 block text-label-md text-on-surface-variant">{{ __('s/d :tgl', ['tgl' => $product->warrantyEndsAt()->format('d M Y')]) }}</span>
                                    @endif
                                </td>
                                <td data-label="{{ __('Jumlah Service') }}"><span class="tnum">{{ $product->services_count }}</span></td>
                                <td data-label="{{ __('Aksi') }}" class="td-r"><a href="{{ route('admin.products.show', $product) }}" wire:navigate class="btn btn-dark btn-detail btn-sm">{{ __('Detail →') }}</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $products->links('pagination.asia-baut') }}</div>
        @endif
    </section>
</div>
