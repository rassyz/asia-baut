<div class="mx-auto max-w-107.5 px-4 pb-10">
    <header class="flex items-center py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('logo-asiabaut.svg') }}" alt="{{ __('Logo Asia Baut') }}" class="size-9">
            <span class="font-bold tracking-wide">{{ __('ASIA BAUT') }}</span>
        </a>
        <span class="ml-auto inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface-elevated px-3 py-1.5 text-label-md text-on-surface-variant"><span class="material-symbols-outlined text-[14px] text-amber" aria-hidden="true">qr_code_2</span>{{ __('Halaman Customer') }}</span>
    </header>

    <main>
        @php
            $aktif = $product->is_active && $product->warrantyIsActive();
            $berakhir = $product->warrantyEndsAt();
            $sisaBulan = $aktif ? max(0, (int) now()->diffInMonths($berakhir)) : 0;
            $totalHari = $berakhir ? max(1, $product->purchase_date->diffInDays($berakhir)) : 1;
            $terpakai = $aktif ? min(100, max(0, (int) round($product->purchase_date->diffInDays(now()) / $totalHari * 100))) : 100;
            $bulanTerpakai = $product->purchase_date ? min($product->warranty_months, (int) $product->purchase_date->diffInMonths(now())) : 0;
        @endphp

        <section class="card p-5" aria-label="{{ __('Informasi produk') }}">
            <div class="flex items-start gap-3.5">
                <span class="icon-box ib-amber-tint size-12 flex-none rounded-2xl"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">construction</span></span>
                <div class="min-w-0">
                    <p class="text-label-md font-semibold text-amber">{{ $product->code }}</p>
                    <h1 class="text-[19px] font-bold leading-snug">{{ $product->name }}</h1>
                </div>
                <span class="ml-auto block w-12 flex-none overflow-hidden rounded-xl bg-white p-1 [&>svg]:h-auto [&>svg]:w-full" role="img" aria-label="{{ __('QR Code produk ini') }}">{!! $qrSvg !!}</span>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="inset p-3.5"><p class="text-label-sm text-on-surface-variant">{{ __('Tanggal Pembelian') }}</p><p class="tnum mt-0.5 font-semibold">{{ $product->purchase_date?->format('d M Y') ?? '—' }}</p></div>
                <div class="inset p-3.5"><p class="text-label-sm text-on-surface-variant">{{ __('Merek') }}</p><p class="mt-0.5 font-semibold">{{ $product->brand ?? '—' }}</p></div>
            </div>
        </section>

        @unless ($product->is_active)
            <section class="card mt-4 p-5" aria-label="{{ __('QR belum diaktifkan') }}">
                <div class="flex items-start gap-3.5">
                    <span class="icon-box ib-amber-tint size-11 flex-none rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">power_settings_new</span></span>
                    <div>
                        <h2 class="font-bold">{{ __('QR Produk Ini Belum Diaktifkan') }}</h2>
                        <p class="mt-1 text-body-sm leading-relaxed text-on-surface-variant">{{ __('Aktivasi dilakukan oleh toko saat produk pertama kali dibeli. Setelah aktif, halaman ini menampilkan masa garansi dan Anda dapat mengajukan klaim garansi dari sini.') }}</p>
                    </div>
                </div>
            </section>
        @endunless

        @if ($product->is_active)
        <section class="card mt-4 p-5" aria-label="{{ __('Garansi') }}">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-amber" aria-hidden="true">verified_user</span>
                <h2 class="font-semibold">{{ __('Garansi') }}</h2>
                <span class="ml-auto flex items-center gap-2">
                    <span class="text-body-sm text-on-surface-variant">{{ $aktif ? __('Sisa :n bulan', ['n' => $sisaBulan]) : __('Sudah berakhir') }}</span>
                    @if ($aktif)
                        <span class="badge badge-aktif-solid px-3!">{{ __('Aktif') }}</span>
                    @else
                        <span class="badge badge-habis-solid px-3!">{{ __('Habis') }}</span>
                    @endif
                </span>
            </div>
            <div class="mt-3.5 h-2 overflow-hidden rounded-full bg-surface-elevated" role="progressbar" aria-valuenow="{{ $terpakai }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ __('Masa garansi terpakai') }}"><div class="h-full rounded-full bg-primary" style="width:{{ $terpakai }}%"></div></div>
            <div class="mt-2.5 flex items-center justify-between text-label-md text-on-surface-variant">
                <span>{{ __('Berlaku hingga :tgl', ['tgl' => $berakhir->format('d M Y')]) }}</span>
                <span class="tnum">{{ $bulanTerpakai }} / {{ $product->warranty_months }} {{ __('bln') }}</span>
            </div>
            @if ($aktif)
                <p class="mt-3 text-label-md leading-relaxed text-on-surface-variant">{{ __('Klaim garansi dapat diajukan selama masa garansi aktif.') }}</p>
            @endif
        </section>

        @endif

        @if ($activeService)
            @php
                $stAktif = $activeService->status->value;
                $langkah3 = in_array($stAktif, ['progress', 'on_hold'], true) ? 'current' : 'waiting';
            @endphp
            <section class="card-brand-border mt-4 rounded-xl2! p-5" aria-label="{{ __('Service berlangsung') }}">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-label-lg font-semibold text-amber">{{ __('Service Berlangsung') }}</h2>
                    <span class="badge {{ match($stAktif) { 'progress' => 'badge-progress', 'on_hold' => 'badge-onhold', default => 'badge-waiting' } }}"><span class="dot"></span>{{ $activeService->status->label() }}</span>
                </div>
                @if ($activeService->queue_number)
                    <div class="mt-2 flex items-baseline gap-2.5"><span class="tnum text-[34px] font-bold leading-none text-amber">{{ str_pad($activeService->queue_number, 3, '0', STR_PAD_LEFT) }}</span><span class="text-label-md text-on-surface-variant">{{ __('Nomor Antrean') }}</span></div>
                @else
                    <p class="mt-2 text-body-md text-on-surface-variant">{{ __('Barang belum diterima di toko. Antrean dimulai saat barang Anda kami terima.') }}</p>
                @endif
                <div class="inset mt-4 flex flex-col gap-4 p-4">
                    <div class="flex gap-3">
                        <span class="icon-box ib-green-tint size-8 flex-none rounded-full"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span></span>
                        <div><p class="text-body-md font-semibold">{{ __('Klaim Disetujui') }} ✓</p><p class="text-label-md text-success">{{ __('Selesai') }}</p></div>
                    </div>
                    @if ($activeService->received_at)
                        <div class="flex gap-3">
                            <span class="icon-box ib-green-tint size-8 flex-none rounded-full"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span></span>
                            <div><p class="text-body-md font-semibold">{{ __('Barang Diterima di Toko') }} ✓</p><p class="text-label-md text-success">{{ $activeService->received_at->format('d M Y, H.i') }}</p></div>
                        </div>
                    @else
                        <div class="flex gap-3">
                            <span class="flex size-8 flex-none items-center justify-center rounded-full border-[1.5px] border-primary-bright"><span class="size-2 rounded-full bg-primary-bright"></span></span>
                            <div><p class="text-body-md font-semibold">{{ __('Barang Diterima di Toko') }}</p><p class="text-label-md font-medium text-amber">{{ __('Sedang Berlangsung') }}</p></div>
                        </div>
                    @endif
                    @if ($langkah3 === 'current')
                        <div class="flex gap-3">
                            <span class="flex size-8 flex-none items-center justify-center rounded-full border-[1.5px] border-primary-bright"><span class="size-2 rounded-full bg-primary-bright"></span></span>
                            <div><p class="text-body-md font-semibold">{{ __('Dikerjakan Teknisi') }}</p><p class="text-label-md font-medium text-amber">{{ $stAktif === 'on_hold' ? __('Ditahan sementara') : __('Sedang Berlangsung') }}</p></div>
                        </div>
                    @else
                        <div class="flex gap-3">
                            <span class="icon-box size-8 flex-none rounded-full bg-surface-elevated text-on-surface-variant"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule</span></span>
                            <div><p class="text-body-md font-semibold text-on-surface-variant">{{ __('Dikerjakan Teknisi') }}</p><p class="text-label-md text-on-surface-variant">{{ __('Menunggu') }}</p></div>
                        </div>
                    @endif
                    <div class="flex gap-3">
                        <span class="icon-box size-8 flex-none rounded-full bg-surface-elevated text-on-surface-variant"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule</span></span>
                        <div><p class="text-body-md font-semibold text-on-surface-variant">{{ __('Selesai & Siap Diambil') }}</p><p class="text-label-md text-on-surface-variant">{{ __('Menunggu') }}</p></div>
                    </div>
                </div>
                <div class="mt-4 flex gap-2.5 rounded-2xl border border-primary/25 bg-primary-container/60 px-4 py-3 text-body-sm leading-relaxed text-on-primary-container">
                    <span class="material-symbols-outlined shrink-0 text-[18px]" aria-hidden="true">info</span>
                    <p>{{ __('Antrean FCFS dimulai sejak barang diterima fisik di toko, bukan sejak klaim diajukan.') }}</p>
                </div>
            </section>
        @endif

        @if ($readyService)
            <section class="mt-4 rounded-xl2 border border-success/40 bg-surface-card p-5" aria-label="{{ __('Siap diambil') }}">
                <span class="badge badge-done"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span>{{ __('Selesai') }}</span>
                <div class="mt-3.5 flex items-start gap-3.5">
                    <span class="icon-box ib-green-tint size-12 flex-none rounded-full"><span class="material-symbols-outlined text-[26px]" aria-hidden="true">check_circle</span></span>
                    <div>
                        <h2 class="text-[19px] font-bold leading-snug">{{ __('Service Selesai — Siap Diambil') }}</h2>
                        <p class="mt-1 text-body-sm text-on-surface-variant">{{ __('Perbaikan selesai pada :waktu. Tunjukkan halaman ini saat mengambil barang di toko, atau hubungi kami bila ingin dikirim via ekspedisi.', ['waktu' => $readyService->completed_at?->format('d M Y, H.i')]) }}</p>
                    </div>
                </div>
            </section>
        @endif

        @if ($product->is_active)
        <section class="card-promo mt-4 p-5" aria-label="{{ __('Ajukan klaim garansi') }}">
            <h2 class="font-bold">{{ __('Perlu Klaim Garansi?') }}</h2>
            @if ($aktif)
                <p class="mt-1 text-body-sm text-on-surface-variant">{{ __('Ajukan klaim digital tanpa akun — cukup siapkan bukti pembelian (nota / invoice) dan video unboxing bila ada.') }}</p>
                <a href="{{ route('produk.klaim', $product->qr_token) }}" class="btn btn-primary mt-4 w-full"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">receipt_long</span>{{ __('Ajukan Klaim') }}</a>
            @else
                <p class="mt-1 text-body-sm font-medium text-error">{{ __('Masa garansi produk ini sudah berakhir, sehingga klaim garansi tidak dapat diajukan. Silakan hubungi toko untuk opsi service berbayar.') }}</p>
            @endif
        </section>

        @endif

        <section class="card mt-4 p-5" aria-label="{{ __('Riwayat service produk ini') }}">
            <h2 class="text-title-sm font-semibold">{{ __('Riwayat Service Produk Ini') }}</h2>
            @if ($services->isEmpty())
                <p class="mt-3 text-body-sm text-on-surface-variant">{{ __('Belum ada riwayat service untuk produk ini.') }}</p>
            @else
                <div class="mt-3 flex flex-col gap-3">
                    @foreach ($services as $service)
                        <div class="inset flex items-center gap-3 px-4 py-3">
                            <div class="min-w-0">
                                <p class="tnum text-label-sm text-on-surface-variant">{{ $service->created_at->format('d M Y') }}</p>
                                <p class="text-body-md">{{ $service->queue_number ? __('Antrean :n', ['n' => str_pad($service->queue_number, 3, '0', STR_PAD_LEFT)]) : __('Belum masuk antrean') }}</p>
                            </div>
                            <span class="badge ml-auto {{ match($service->status->value) { 'progress' => 'badge-progress', 'on_hold' => 'badge-onhold', 'done' => 'badge-done', 'picked' => 'badge-picked', default => 'badge-waiting' } }}"><span class="dot"></span>{{ $service->status->label() }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
</div>
