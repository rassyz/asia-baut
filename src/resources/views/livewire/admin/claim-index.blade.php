<div>
    <div class="flex flex-wrap items-center gap-3">
        <div class="min-w-52">
            <h1 class="text-headline-lg font-bold">{{ __('Klaim') }}</h1>
            <p class="mt-0.5 text-body-md text-on-surface-variant">{{ __('Validasi klaim garansi dari customer.') }}</p>
        </div>
        <div class="flex w-full flex-col gap-2.5 sm:ml-auto sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
            @if ($pendingCount > 0)
                <span class="inline-flex items-center justify-center gap-2 rounded-full border border-warning/40 bg-primary-container px-4 py-2 text-label-lg font-semibold text-amber sm:justify-start"><span class="size-2 rounded-full bg-amber" aria-hidden="true"></span>{{ __(':count Menunggu Validasi', ['count' => $pendingCount]) }}</span>
            @endif
            <span class="inline-flex items-center justify-center gap-2 rounded-full border border-outline-variant bg-surface-elevated px-4 py-2 text-label-lg font-semibold sm:justify-start"><span class="size-2 rounded-full bg-success" aria-hidden="true"></span>{{ __(':count Disetujui bulan ini', ['count' => $approvedThisMonth]) }}</span>
        </div>
    </div>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
        <div class="tabs flex w-full gap-2 sm:w-auto" role="tablist" aria-label="{{ __('Filter status klaim') }}">
            @foreach (['semua' => __('Semua'), 'menunggu' => __('Menunggu'), 'disetujui' => __('Disetujui'), 'ditolak' => __('Ditolak')] as $value => $label)
                <button type="button" role="tab" aria-selected="{{ $filter === $value ? 'true' : 'false' }}" wire:click="setFilter('{{ $value }}')" class="tab flex-1 justify-center sm:flex-none{{ $filter === $value ? ' tab-active' : '' }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="relative w-full sm:ml-auto sm:max-w-xs">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">search</span>
            <label class="sr-only" for="cari-klaim">{{ __('Cari klaim') }}</label>
            <input id="cari-klaim" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari customer, HP, produk, kode...') }}" class="input input-l py-2.5!">
        </div>
    </div>

    <section class="card mt-4 p-6" aria-label="{{ __('Daftar klaim') }}">
        <div class="flex items-center gap-3">
            <h2 class="text-title-md font-semibold">{{ __('Daftar Klaim') }}</h2>
            <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count klaim', ['count' => $claims->total()]) }}</span>
        </div>

        @if ($claims->isEmpty())
            <div class="py-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-on-surface-variant" aria-hidden="true">verified_user</span>
                <p class="mt-3 font-semibold">{{ __('Tidak ada klaim') }}</p>
                <p class="mx-auto mt-1 max-w-sm text-body-sm text-on-surface-variant">{{ __('Belum ada klaim pada filter ini. Klaim baru dari customer akan muncul di sini.') }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="tbl mt-2 min-w-270 [&_td]:whitespace-nowrap">
                    <caption class="sr-only">{{ __('Daftar klaim garansi') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ __('ID Klaim') }}</th>
                            <th scope="col">{{ __('Customer') }}</th>
                            <th scope="col">{{ __('Produk') }}</th>
                            <th scope="col">{{ __('Tgl. Pembelian') }}</th>
                            <th scope="col">{{ __('Garansi') }}</th>
                            <th scope="col">{{ __('Tgl. Pengajuan') }}</th>
                            <th scope="col">{{ __('Bukti') }}</th>
                            <th scope="col">{{ __('Status Klaim') }}</th>
                            <th scope="col" class="th-r">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($claims as $claim)
                            @php
                                $produk = $claim->product;
                                $gAktif = $produk->warrantyIsActive();
                                $sisaBulan = $gAktif ? (int) now()->diffInMonths($produk->warrantyEndsAt()) : 0;
                                $hp = $claim->customer->phone;
                                $hpSamaran = strlen($hp) > 8 ? substr($hp, 0, 4).'••••'.substr($hp, -4) : $hp;
                                $cst = $claim->status->value;
                            @endphp
                            <tr>
                                <td data-label="{{ __('ID Klaim') }}"><span class="font-semibold text-amber">KLM-{{ str_pad($claim->id, 3, '0', STR_PAD_LEFT) }}</span></td>
                                <td data-label="{{ __('Customer') }}">
                                    <span class="block font-semibold">{{ $claim->customer->name }}</span>
                                    <span class="tnum block text-label-md text-on-surface-variant">{{ $hpSamaran }}</span>
                                </td>
                                <td data-label="{{ __('Produk') }}">{{ $produk->name }}</td>
                                <td data-label="{{ __('Tgl. Pembelian') }}"><span class="tnum text-on-surface-variant">{{ $produk->purchase_date->format('d M Y') }}</span></td>
                                <td data-label="{{ __('Garansi') }}">
                                    @if ($gAktif)
                                        <span class="badge badge-aktif"><span class="dot"></span>{{ $sisaBulan > 0 ? __('Aktif — Sisa :n bulan', ['n' => $sisaBulan]) : __('Aktif') }}</span>
                                    @else
                                        <span class="badge badge-habis-o"><span class="dot"></span>{{ __('Habis') }}</span>
                                    @endif
                                </td>
                                <td data-label="{{ __('Tgl. Pengajuan') }}"><span class="tnum text-on-surface-variant">{{ $claim->created_at->format('d M Y') }}</span></td>
                                <td data-label="{{ __('Bukti') }}">
                                    <span class="flex flex-nowrap gap-1.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-surface-elevated px-2 py-1 text-label-md text-on-surface-variant"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">receipt_long</span>{{ __('Nota') }}</span>
                                        @if ($claim->unboxing_video_path)
                                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-surface-elevated px-2 py-1 text-label-md text-on-surface-variant"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">videocam</span>{{ __('Video') }}</span>
                                        @endif
                                    </span>
                                </td>
                                <td data-label="{{ __('Status Klaim') }}">
                                    <span class="badge {{ $cst === 'menunggu' ? 'badge-menunggu' : ($cst === 'disetujui' ? 'badge-disetujui' : 'badge-ditolak') }}"><span class="dot"></span>{{ $claim->status->label() }}</span>
                                </td>
                                <td data-label="{{ __('Aksi') }}" class="td-r">
                                    <a href="{{ route('admin.claims.show', $claim) }}" wire:navigate class="btn {{ $cst === 'menunggu' ? 'btn-primary' : 'btn-dark' }} btn-detail btn-sm">{{ __('Detail →') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $claims->links('pagination.asia-baut') }}</div>
        @endif
    </section>
</div>
