<div>
    @php
        $aktif = $product->is_active && $product->warrantyIsActive();
        $akhirGaransi = $product->warrantyEndsAt();
        $sisaBulan = $aktif ? (int) now()->diffInMonths($akhirGaransi) : 0;
        $totalHari = $akhirGaransi ? max(1, $product->purchase_date->diffInDays($akhirGaransi)) : 1;
        $terpakai = $product->purchase_date ? min($totalHari, $product->purchase_date->diffInDays(now())) : 0;
        $persenGaransi = $aktif ? round($terpakai / $totalHari * 100) : 100;
        $ketahanan = ['L' => '±7%', 'M' => '±15%', 'Q' => '±25%', 'H' => '±30%'][$product->qr_correction_level] ?? '±30%';
        $gabungan = $claims->map(fn ($c) => ['jenis' => 'klaim', 'data' => $c])
            ->concat($services->map(fn ($s) => ['jenis' => 'service', 'data' => $s]))
            ->sortByDesc(fn ($item) => $item['data']->created_at)
            ->take(10);
    @endphp

    <div class="mt-2">
        <a href="{{ route('admin.products.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-label-lg font-semibold text-primary-bright hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>{{ __('Kembali ke Produk') }}</a>
    </div>

    <x-flash-toast />

    @if ($product->is_active)
        <section class="card mt-6 flex flex-wrap items-center gap-4 p-6" aria-label="{{ __('Status aktivasi QR') }}">
            <span class="icon-box ib-green-tint size-12 flex-none rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">power_settings_new</span></span>
            <div class="min-w-0">
                <p class="font-semibold">{{ __('QR Produk Aktif') }}</p>
                <p class="mt-0.5 text-body-sm text-on-surface-variant">{{ __('Diaktifkan :tanggal', ['tanggal' => $product->activated_at?->format('d M Y') ?? '—']) }} · {{ __('garansi berjalan sejak pembelian :tanggal', ['tanggal' => $product->purchase_date?->format('d M Y') ?? '—']) }}</p>
            </div>
            <div class="sm:ml-auto">
                <x-confirm-action action="deactivate" class="btn btn-dark" title="{{ __('Nonaktifkan QR Produk?') }}" message="{{ __('QR tidak lagi dapat dipakai untuk klaim sampai diaktifkan kembali. Penonaktifan ditolak bila masih ada klaim menunggu atau service berjalan.') }}" confirm-label="{{ __('Ya, Nonaktifkan') }}" icon="power_settings_new">{{ __('Nonaktifkan QR') }}</x-confirm-action>
            </div>
        </section>
    @else
        <section class="card mt-6 p-6" aria-label="{{ __('Aktivasi QR produk') }}">
            <div class="flex flex-wrap items-start gap-4">
                <span class="icon-box ib-amber-tint size-12 flex-none rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">power_settings_new</span></span>
                <div class="min-w-52 flex-1">
                    <p class="font-semibold">{{ __('QR Produk Belum Aktif') }}</p>
                    <p class="mt-0.5 max-w-xl text-body-sm leading-relaxed text-on-surface-variant">{{ __('Produk ini masih berstatus stok. Aktifkan QR saat produk pertama kali dibeli customer — garansi mulai berjalan dari tanggal pembelian yang diisi.') }}</p>
                </div>
            </div>
            <div class="mt-4 flex flex-wrap items-end gap-3">
                <div class="w-full sm:w-56">
                    <label for="tanggal-aktivasi" class="mb-1.5 block text-label-lg font-medium">{{ __('Tanggal Pembelian') }}</label>
                    <input id="tanggal-aktivasi" type="date" wire:model="activationDate" class="input">
                    @error('activationDate') <p class="mt-1.5 text-body-sm text-error">{{ $message }}</p> @enderror
                </div>
                <x-confirm-action action="activate" class="btn btn-primary" title="{{ __('Aktifkan QR Produk?') }}" message="{{ __('Setelah aktif, customer dapat mengajukan klaim garansi dan garansi mulai berjalan dari tanggal pembelian yang dipilih.') }}" confirm-label="{{ __('Ya, Aktifkan') }}" icon="power_settings_new">{{ __('Aktifkan QR') }}</x-confirm-action>
            </div>
        </section>
    @endif

    <div class="mt-3 flex flex-wrap items-start gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-headline-lg font-bold">{{ $product->name }}</h1>
                @if ($aktif)
                    <span class="badge badge-aktif"><span class="dot"></span>{{ __('Garansi Aktif') }}</span>
                @else
                    <span class="badge badge-habis-solid"><span class="dot"></span>{{ __('Garansi Habis') }}</span>
                @endif
            </div>
            <p class="mt-1 text-body-md text-on-surface-variant">{{ __('Kode Produk :kode — Terdaftar :tgl.', ['kode' => $product->code, 'tgl' => $product->created_at->format('d M Y')]) }}</p>
        </div>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('admin.products.edit', $product) }}" wire:navigate class="btn btn-dark btn-sm"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>{{ __('Edit Produk') }}</a>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_370px]">
        <div class="flex min-w-0 flex-col gap-6">
            <section class="card p-6" aria-label="{{ __('Informasi produk') }}">
                <h2 class="text-title-md font-semibold">{{ __('Informasi Produk') }}</h2>
                <div class="inset mt-4 flex items-center gap-4 p-4">
                    <span class="icon-box ib-amber-tint size-12 rounded-full"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">construction</span></span>
                    <div>
                        <p class="font-semibold">{{ $product->name }}</p>
                        <p class="text-label-md font-semibold text-amber">{{ $product->code }}</p>
                    </div>
                </div>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Nama Produk') }}</p><p class="mt-0.5 font-semibold">{{ $product->name }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Merek') }}</p><p class="mt-0.5 font-semibold">{{ $product->brand ?? '-' }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Kode Produk') }}</p><p class="mt-0.5 font-semibold text-amber">{{ $product->code }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Tanggal Pembelian') }}</p><p class="tnum mt-0.5 font-semibold">{{ $product->purchase_date?->format('d M Y') ?? '—' }}</p></div>
                    <div class="inset p-4 sm:col-span-2"><p class="text-label-sm text-on-surface-variant">{{ __('Masa Garansi (bulan)') }}</p><p class="tnum mt-0.5 font-semibold">{{ $product->warranty_months }}</p></div>
                </div>
            </section>

            @if ($product->is_active)
            <section class="card p-6" aria-label="{{ __('Garansi') }}">
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-title-md font-semibold">{{ __('Garansi') }}</h2>
                    @if ($aktif)
                        <span class="badge badge-aktif">{{ __('Aktif') }}</span>
                        <span class="ml-auto text-headline-md font-bold">{{ $sisaBulan > 0 ? __('Sisa :n bulan', ['n' => $sisaBulan]) : __('Kurang dari 1 bulan') }}</span>
                    @else
                        <span class="badge badge-habis">{{ __('Habis') }}</span>
                        <span class="ml-auto text-headline-md font-bold">{{ __('Sudah berakhir') }}</span>
                    @endif
                </div>
                <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-surface-elevated">
                    <div class="h-full rounded-full bg-primary" style="width: {{ $persenGaransi }}%"></div>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Masa Garansi') }}</p><p class="mt-0.5 font-semibold">{{ __(':n bulan', ['n' => $product->warranty_months]) }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Berlaku Sejak') }}</p><p class="tnum mt-0.5 font-semibold">{{ $product->purchase_date->format('d M Y') }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Berakhir') }}</p><p class="tnum mt-0.5 font-semibold">{{ $akhirGaransi->format('d M Y') }}</p></div>
                </div>
                @unless ($aktif)
                    <div class="inset mt-3 flex flex-wrap items-center gap-3 px-4 py-3">
                        <span class="badge badge-habis">{{ __('Habis') }}</span>
                        <span class="text-body-sm">{{ __('Garansi berakhir — klaim tidak dapat diajukan') }}</span>
                    </div>
                @endunless
            </section>
            @endif

            <section class="card p-6" aria-label="{{ __('Klaim dan service produk ini') }}">
                <h2 class="text-title-md font-semibold">{{ __('Klaim & Service Produk Ini') }}</h2>
                @if ($gabungan->isEmpty())
                    <p class="mt-4 text-body-md text-on-surface-variant">{{ __('Belum ada klaim atau service untuk produk ini.') }}</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="tbl mt-2 min-w-140">
                            <caption class="sr-only">{{ __('Riwayat klaim dan service produk ini') }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('Tanggal') }}</th>
                                    <th scope="col">{{ __('Jenis') }}</th>
                                    <th scope="col">{{ __('Keterangan') }}</th>
                                    <th scope="col">{{ __('Status') }}</th>
                                    <th scope="col" class="th-r">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($gabungan as $item)
                                    @php $d = $item['data']; @endphp
                                    <tr>
                                        <td data-label="{{ __('Tanggal') }}"><span class="tnum text-on-surface-variant">{{ $d->created_at->format('d M Y') }}</span></td>
                                        <td data-label="{{ __('Jenis') }}">
                                            @if ($item['jenis'] === 'klaim')
                                                <span class="rounded-full bg-surface-elevated px-2.5 py-0.5 text-label-md">{{ __('Klaim') }}</span>
                                            @else
                                                <span class="rounded-full bg-primary-container px-2.5 py-0.5 text-label-md text-on-primary-container">{{ __('Service') }}</span>
                                            @endif
                                        </td>
                                        <td data-label="{{ __('Keterangan') }}">
                                            @if ($item['jenis'] === 'klaim')
                                                {{ \Illuminate\Support\Str::limit($d->issue_description, 60) }}
                                            @else
                                                {{ $d->queue_number ? __('Nomor antrean :n', ['n' => str_pad($d->queue_number, 3, '0', STR_PAD_LEFT)]) : __('Menunggu penerimaan barang') }}
                                            @endif
                                        </td>
                                        <td data-label="{{ __('Status') }}">
                                            @if ($item['jenis'] === 'klaim')
                                                @php $cst = $d->status->value; @endphp
                                                <span class="badge {{ $cst === 'menunggu' ? 'badge-menunggu' : ($cst === 'disetujui' ? 'badge-disetujui' : 'badge-ditolak') }}"><span class="dot"></span>{{ $d->status->label() }}</span>
                                            @else
                                                @php $sst = $d->status->value; @endphp
                                                <span class="badge {{ match($sst) { 'progress' => 'badge-progress', 'on_hold' => 'badge-onhold', 'done' => 'badge-done', 'picked' => 'badge-picked', default => 'badge-waiting' } }}"><span class="dot"></span>{{ $d->status->label() }}</span>
                                            @endif
                                        </td>
                                        <td data-label="{{ __('Aksi') }}" class="td-r">
                                            @if ($item['jenis'] === 'klaim')
                                                <a href="{{ route('admin.claims.show', $d) }}" wire:navigate class="btn btn-dark btn-sm">{{ __('Lihat') }}</a>
                                            @else
                                                <a href="{{ route('admin.services.show', $d) }}" wire:navigate class="btn btn-dark btn-sm">{{ __('Lihat') }}</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        <div class="flex flex-col gap-6">
            <section class="card-brand-border p-6 text-center" aria-label="{{ __('QR Code produk') }}">
                <h2 class="text-title-md font-semibold">{{ __('QR Code Produk') }}</h2>
                <span class="mt-3 inline-block rounded-full bg-amber px-3 py-1 text-label-md font-semibold text-on-amber">{{ __('Reed-Solomon — Level :level', ['level' => $product->qr_correction_level]) }}</span>
                <div class="mx-auto mt-4 max-w-65 overflow-hidden rounded-2xl bg-white p-3 [&>svg]:h-auto [&>svg]:w-full">
                    {!! $qrSvg !!}
                </div>
                <p class="mt-4 text-body-sm leading-relaxed text-on-surface-variant">{{ __('Satu QR untuk satu produk — dibuat sekali, tidak berubah, dipakai ulang untuk cek garansi, klaim, dan lacak status.') }}</p>
                <div class="mt-4 flex items-center justify-between rounded-full bg-surface px-4 py-2.5">
                    <span class="text-body-sm text-on-surface-variant">{{ __('Ketahanan kerusakan') }}</span>
                    <span class="font-bold text-amber">{{ $ketahanan }}</span>
                </div>
                <p class="mt-5 text-left text-label-md text-on-surface-variant">{{ __('Tautan Publik Customer') }}</p>
                <div class="mt-2 flex items-center gap-2 rounded-full border border-outline-variant bg-surface py-1.5 pl-4 pr-1.5">
                    <span class="min-w-0 flex-1 truncate text-left text-body-sm">{{ $payload }}</span>
                    <button type="button" class="btn btn-dark btn-sm" onclick="navigator.clipboard.writeText('{{ $payload }}')">{{ __('Salin') }}</button>
                </div>
                <a href="{{ $payload }}" target="_blank" rel="noopener" class="btn btn-dark mt-3 w-full"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>{{ __('Pratinjau Halaman Customer') }}</a>
                <a href="{{ route('admin.products.qr-png', $product) }}" class="btn btn-primary mt-3 w-full"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>{{ __('Unduh QR (PNG)') }}</a>
                <a href="{{ route('admin.products.print', $product) }}" target="_blank" class="btn btn-dark mt-3 w-full"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span>{{ __('Cetak Label QR') }}</a>
            </section>

            <section class="card p-5" aria-label="{{ __('Pratinjau label fisik') }}">
                <h2 class="text-title-sm font-semibold">{{ __('Pratinjau Label Fisik') }}</h2>
                <div class="mt-3 flex items-center gap-3 rounded-xl bg-white p-3">
                    <span class="block w-14 flex-none [&>svg]:h-auto [&>svg]:w-full">{!! $qrSvg !!}</span>
                    <span>
                        <span class="block text-[10px] font-bold tracking-[0.18em] text-primary">ASIA BAUT</span>
                        <span class="block text-[13px] font-bold leading-tight text-zinc-900">{{ $product->name }}</span>
                        <span class="block text-[11px] text-zinc-700">{{ $product->code }}</span>
                        <span class="block text-[10px] text-zinc-500">{{ __('Scan untuk garansi & service') }}</span>
                    </span>
                </div>
            </section>

            <div class="info-amber">
                <span class="material-symbols-outlined shrink-0 text-[18px] text-amber" aria-hidden="true">info</span>
                <p>{{ __('Tempel label QR pada produk saat produk dijual. Jika label rusak sampai :tahan, QR masih dapat dipindai — di atas itu, cari produk lewat Kode Produk di halaman Produk.', ['tahan' => $ketahanan]) }}</p>
            </div>
        </div>
    </div>
</div>
