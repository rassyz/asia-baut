<div>
    @if ($user->isAdmin())
        <div class="mt-6 grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="flex min-w-0 flex-col gap-6">
                {{-- ===== Hero Admin ===== --}}
                <section class="card-brand-border relative overflow-hidden p-6" aria-label="{{ __('Antrean Service FCFS') }}">
                    <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center">
                        <div class="min-w-0 flex-1">
                            <span class="badge-progress"><span class="size-1.5 rounded-full bg-primary-bright" aria-hidden="true"></span>{{ __('Antrean Service FCFS — First Come, First Served') }}</span>
                            <h2 class="mt-4 text-headline-lg font-bold">{{ __('Kelola antrean service tanpa ribet') }}</h2>
                            <p class="mt-2 max-w-md text-body-md text-on-surface-variant">{{ __('Pindai QR produk, terima barang, dan pantau status service customer secara real-time dari satu tempat.') }}</p>
                            <div class="mt-5 flex flex-wrap gap-3">
                                <a href="{{ route('admin.services.index') }}" wire:navigate class="btn btn-primary">{{ __('Terima Barang') }}</a>
                                <a href="{{ route('admin.products.index') }}" wire:navigate class="btn btn-outline">{{ __('Lihat Produk') }}</a>
                            </div>
                        </div>
                        <div class="relative hidden h-36 w-56 shrink-0 items-center justify-center overflow-hidden rounded-2xl2 bg-surface-elevated sm:flex" role="img" aria-label="{{ __('Ilustrasi pemindaian QR produk') }}">
                            <span class="material-symbols-outlined text-[56px] text-primary-bright" aria-hidden="true">qr_code_scanner</span>
                        </div>
                    </div>
                </section>

                {{-- ===== Menu Cepat ===== --}}
                <section aria-label="{{ __('Menu Cepat') }}">
                    <h2 class="text-title-md font-semibold">{{ __('Menu Cepat') }}</h2>
                    <div class="mt-3 grid grid-cols-2 gap-4 lg:grid-cols-4">
                        <a href="{{ route('admin.products.create') }}" wire:navigate class="card tile-hover p-4">
                            <span class="icon-box ib-orange size-11 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">add_box</span></span>
                            <span class="mt-3 block text-title-sm font-semibold">{{ __('Tambah Produk') }}</span>
                            <span class="mt-1 block text-body-sm text-on-surface-variant">{{ __('Daftarkan produk dan buat QR Code garansinya.') }}</span>
                        </a>
                        <a href="{{ route('admin.claims.index') }}" wire:navigate class="card tile-hover p-4">
                            <span class="icon-box ib-amber size-11 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">verified_user</span></span>
                            <span class="mt-3 block text-title-sm font-semibold">{{ __('Validasi Klaim') }}</span>
                            <span class="mt-1 block text-body-sm text-on-surface-variant">{{ __('Periksa dan setujui klaim garansi masuk.') }}</span>
                        </a>
                        <a href="{{ route('admin.services.index') }}" wire:navigate class="card tile-hover p-4">
                            <span class="icon-box ib-orange size-11 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">qr_code_scanner</span></span>
                            <span class="mt-3 block text-title-sm font-semibold">{{ __('Terima Barang') }}</span>
                            <span class="mt-1 block text-body-sm text-on-surface-variant">{{ __('Catat penerimaan fisik dan masukkan ke antrean FCFS.') }}</span>
                        </a>
                        <a href="{{ route('admin.history') }}" wire:navigate class="card tile-hover p-4">
                            <span class="icon-box ib-amber size-11 rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">receipt_long</span></span>
                            <span class="mt-3 block text-title-sm font-semibold">{{ __('Riwayat') }}</span>
                            <span class="mt-1 block text-body-sm text-on-surface-variant">{{ __('Lihat riwayat service yang sudah tuntas.') }}</span>
                        </a>
                    </div>
                </section>

                {{-- ===== Ringkasan Antrean ===== --}}
                <section class="card p-6" aria-label="{{ __('Ringkasan antrean bulan ini') }}">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-title-md font-semibold">{{ __('Ringkasan Antrean') }}</h2>
                            <p class="mt-0.5 text-body-sm text-on-surface-variant">{{ __('Unit masuk vs selesai — :bulan', ['bulan' => now()->translatedFormat('F Y')]) }}</p>
                        </div>
                        <div class="flex items-center gap-4 text-label-md text-on-surface-variant">
                            <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-primary-bright" aria-hidden="true"></span>{{ __('Masuk') }}</span>
                            <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-amber" aria-hidden="true"></span>{{ __('Selesai') }}</span>
                        </div>
                    </div>
                    <div class="mt-5 grid items-center gap-6 lg:grid-cols-[minmax(0,1fr)_230px]">
                        <div>
                            <div class="relative">
                                <div class="flex h-40 flex-col justify-between text-right text-[11px] text-on-surface-variant" aria-hidden="true">
                                    @foreach ($grafik['tiks'] as $tik)
                                        <span class="tnum">{{ $tik }}</span>
                                    @endforeach
                                </div>
                                <svg class="absolute inset-0 h-full w-full pl-8" viewBox="0 0 560 150" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="{{ $grafik['areaMasuk'] }}" fill="var(--color-primary-bright)" opacity="0.25"/>
                                    <path d="{{ $grafik['jalurMasuk'] }}" fill="none" stroke="var(--color-primary-bright)" stroke-width="2.5" stroke-linecap="round"/>
                                    <path d="{{ $grafik['jalurSelesai'] }}" fill="none" stroke="var(--color-amber)" stroke-width="2.5" stroke-linecap="round"/>
                                    @if ($grafik['puncak'])
                                        <circle cx="{{ $grafik['puncak']['x'] }}" cy="{{ $grafik['puncak']['y'] }}" r="5" fill="var(--color-surface)" stroke="var(--color-primary-bright)" stroke-width="3"/>
                                    @endif
                                </svg>
                                @if ($grafik['puncak'])
                                    <span class="tnum absolute z-10 -translate-x-1/2 rounded-full bg-amber px-2.5 py-1 text-[11px] font-bold text-on-amber" style="left: calc(2rem + (100% - 2rem) * {{ $grafik['puncak']['kiri'] / 100 }}); top: calc({{ $grafik['puncak']['atas'] }}% - 28px)">{{ $grafik['puncak']['nilai'] }} unit</span>
                                @endif
                            </div>
                            <div class="mt-2 flex justify-between pl-8 text-[11px] text-on-surface-variant" aria-hidden="true">
                                @foreach ($grafik['labelHari'] as $label)
                                    <span>{{ $label }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="relative">
                                <svg viewBox="0 0 160 160" class="size-40 -rotate-90" role="img" aria-label="{{ __('Donat antrean hari ini: :selesai selesai, :proses proses, :sisa menunggu', ['selesai' => $donat['selesai'], 'proses' => $donat['proses'], 'sisa' => $donat['sisa']]) }}">
                                    <circle cx="80" cy="80" r="64" fill="none" stroke="var(--color-zinc-muted)" stroke-width="16"/>
                                    <circle cx="80" cy="80" r="64" fill="none" stroke="var(--color-amber)" stroke-width="16" stroke-dasharray="{{ $donat['lenProses'] }} {{ $donat['keliling'] }}" stroke-dashoffset="{{ $donat['offProses'] }}"/>
                                    <circle cx="80" cy="80" r="64" fill="none" stroke="var(--color-primary-bright)" stroke-width="16" stroke-dasharray="{{ $donat['lenSelesai'] }} {{ $donat['keliling'] }}" stroke-dashoffset="0"/>
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="tnum text-display font-bold leading-none">{{ $donat['pusat'] }}</span>
                                    <span class="mt-1 text-label-md text-on-surface-variant">{{ __('Antrean Berjalan') }}</span>
                                </div>
                            </div>
                            <div class="mt-3 flex flex-wrap justify-center gap-x-4 gap-y-1 text-label-md text-on-surface-variant">
                                <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-primary-bright" aria-hidden="true"></span>{{ __('Selesai') }} <span class="tnum font-semibold text-on-surface">{{ $donat['selesai'] }}</span></span>
                                <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-amber" aria-hidden="true"></span>{{ __('Proses') }} <span class="tnum font-semibold text-on-surface">{{ $donat['proses'] }}</span></span>
                                <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-zinc-muted" aria-hidden="true"></span>{{ __('Sisa') }} <span class="tnum font-semibold text-on-surface">{{ $donat['sisa'] }}</span></span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- ===== Rail kanan Admin ===== --}}
            <aside class="flex min-w-0 flex-col gap-6">
                <section class="card p-5" aria-label="{{ __('Ringkasan') }}">
                    <h2 class="text-title-md font-semibold">{{ __('Ringkasan') }}</h2>
                    <div class="mt-4 flex flex-col gap-4">
                        <div class="flex items-center gap-3">
                            <span class="icon-box ib-orange-tint size-10 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">construction</span></span>
                            <span class="min-w-0 flex-1"><span class="block text-body-sm text-on-surface-variant">{{ __('Total Produk') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['total_produk'] }}</span></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="icon-box ib-amber-tint size-10 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">assignment</span></span>
                            <span class="min-w-0 flex-1"><span class="block text-body-sm text-on-surface-variant">{{ __('Klaim Menunggu') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['klaim_menunggu'] }}</span></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="icon-box ib-orange-tint size-10 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">handyman</span></span>
                            <span class="min-w-0 flex-1"><span class="block text-body-sm text-on-surface-variant">{{ __('Dalam Antrean') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['dalam_antrean'] }}</span></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="icon-box ib-green-tint size-10 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span></span>
                            <span class="min-w-0 flex-1"><span class="block text-body-sm text-on-surface-variant">{{ __('Menunggu Pengambilan') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['menunggu_pengambilan'] }}</span></span>
                        </div>
                    </div>
                    <a href="{{ route('admin.history') }}" wire:navigate class="mt-5 flex items-center justify-center gap-2 rounded-full border border-outline-variant py-2.5 text-title-sm font-semibold hover:bg-surface-elevated">{{ __('Lihat Laporan') }}<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
                </section>

                <section class="card p-5" aria-label="{{ __('Aktivitas Terbaru') }}">
                    <div class="flex items-center justify-between">
                        <h2 class="text-title-md font-semibold">{{ __('Aktivitas Terbaru') }}</h2>
                        <a href="{{ route('admin.history') }}" wire:navigate class="text-label-lg font-semibold text-primary-bright hover:underline">{{ __('Lihat semua') }}</a>
                    </div>
                    <ul class="mt-4 flex flex-col gap-4">
                        @forelse ($aktivitas as $a)
                            <li class="flex items-start gap-3">
                                <span class="icon-box {{ $a['tint'] }} size-9 shrink-0 rounded-full"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $a['ikon'] }}</span></span>
                                <span class="min-w-0 flex-1"><span class="block text-body-sm">{{ $a['teks'] }}</span><span class="block text-label-md text-on-surface-variant">{{ $a['waktu'] }}</span></span>
                            </li>
                        @empty
                            <li class="text-body-sm text-on-surface-variant">{{ __('Belum ada aktivitas tercatat.') }}</li>
                        @endforelse
                    </ul>
                </section>

                <section class="card-promo p-5" aria-label="{{ __('Siap Diambil') }}">
                    <div class="flex items-center gap-3">
                        <span class="icon-box size-11 rounded-2xl bg-primary"><span class="material-symbols-outlined text-white" aria-hidden="true">inventory_2</span></span>
                        <h2 class="text-title-md font-semibold">{{ __('Siap Diambil') }}</h2>
                    </div>
                    <p class="mt-3 text-body-sm text-on-surface-variant">
                        @if ($stats['menunggu_pengambilan'] > 0)
                            {{ $stats['menunggu_pengambilan'] }} {{ __('barang selesai dan menunggu diambil customer.') }}
                        @else
                            {{ __('Belum ada barang yang menunggu diambil.') }}
                        @endif
                    </p>
                    <a href="{{ route('admin.services.index') }}" wire:navigate class="btn btn-primary mt-4 w-full">{{ __('Lihat Antrean') }}</a>
                </section>
            </aside>
        </div>
    @else
        <div class="mt-6 grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="flex min-w-0 flex-col gap-6">
                {{-- ===== Hero Teknisi: pekerjaan berjalan ===== --}}
                @if ($heroJob)
                    @php $hst = $heroJob->status instanceof \BackedEnum ? $heroJob->status->value : $heroJob->status; @endphp
                    <section class="card-brand-border relative overflow-hidden p-6" aria-label="{{ __('Pekerjaan Saya') }}">
                        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center">
                            <div class="min-w-0 flex-1">
                                @if ($hst === 'progress')
                                    <span class="badge-progress"><span class="size-1.5 rounded-full bg-primary-bright" aria-hidden="true"></span>Progress</span>
                                @else
                                    <span class="badge-onhold"><span class="size-1.5 rounded-full bg-amber" aria-hidden="true"></span>On-Hold</span>
                                @endif
                                <h2 class="mt-4 text-headline-lg font-bold">{{ $heroJob->product?->name }} — {{ __('Nomor Antrean') }} <span class="tnum">{{ str_pad($heroJob->queue_number, 3, '0', STR_PAD_LEFT) }}</span></h2>
                                <p class="mt-2 text-body-md text-on-surface-variant">{{ __('Customer') }}: {{ $heroJob->customer?->name }} · {{ $heroWaktuLabel }} {{ $heroWaktu?->diffForHumans() }}</p>
                                <div class="mt-5 flex flex-wrap gap-3">
                                    @if ($hst === 'progress')
                                        <a href="{{ route('teknisi.work', $heroJob) }}" wire:navigate class="btn btn-primary"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>{{ __('Selesai') }}</a>
                                        <a href="{{ route('teknisi.work', $heroJob) }}" wire:navigate class="btn btn-outline"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">pause_circle</span>{{ __('Tahan') }}</a>
                                    @else
                                        <a href="{{ route('teknisi.work', $heroJob) }}" wire:navigate class="btn btn-primary"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">play_circle</span>{{ __('Lanjut') }}</a>
                                        <a href="{{ route('teknisi.work', $heroJob) }}" wire:navigate class="btn btn-outline"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>{{ __('Selesai') }}</a>
                                    @endif
                                </div>
                            </div>
                            <div class="relative hidden h-36 w-56 shrink-0 items-center justify-center overflow-hidden rounded-2xl2 bg-surface-elevated sm:flex" role="img" aria-label="{{ __('Ilustrasi pekerjaan service') }}">
                                <span class="material-symbols-outlined text-[56px] text-primary-bright" aria-hidden="true">handyman</span>
                            </div>
                        </div>
                    </section>
                @else
                    <section class="card-brand-border relative overflow-hidden p-6" aria-label="{{ __('Pekerjaan Saya') }}">
                        <span class="badge-waiting"><span class="size-1.5 rounded-full bg-outline" aria-hidden="true"></span>{{ __('Belum Ada Pekerjaan Berjalan') }}</span>
                        <h2 class="mt-4 text-headline-lg font-bold">{{ __('Belum ada pekerjaan yang sedang Anda kerjakan') }}</h2>
                        @if ($nextInQueue)
                            <p class="mt-2 max-w-md text-body-md text-on-surface-variant">{{ __('Antrean berikutnya: :produk — Nomor Antrean :nomor.', ['produk' => $nextInQueue->product?->name, 'nomor' => str_pad($nextInQueue->queue_number, 3, '0', STR_PAD_LEFT)]) }}</p>
                        @else
                            <p class="mt-2 max-w-md text-body-md text-on-surface-variant">{{ __('Antrean menunggu saat ini kosong.') }}</p>
                        @endif
                        <div class="mt-5">
                            <a href="{{ route('teknisi.queue') }}" wire:navigate class="btn btn-primary">{{ __('Lihat Antrean Saya') }}</a>
                        </div>
                    </section>
                @endif

                {{-- ===== Statistik Teknisi ===== --}}
                <section class="grid grid-cols-1 gap-4 min-[480px]:grid-cols-3" aria-label="{{ __('Statistik saya') }}">
                    <div class="card p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-body-sm text-on-surface-variant">{{ __('Sedang Saya Kerjakan') }}</span>
                            <span class="material-symbols-outlined text-[20px] text-primary-bright" aria-hidden="true">handyman</span>
                        </div>
                        <p class="tnum mt-2 text-display font-bold">{{ $stats['sedang_saya_kerjakan'] }}</p>
                    </div>
                    <div class="card p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-body-sm text-on-surface-variant">{{ __('Antrean Menunggu') }}</span>
                            <span class="material-symbols-outlined text-[20px] text-amber" aria-hidden="true">hourglass_top</span>
                        </div>
                        <p class="tnum mt-2 text-display font-bold">{{ $stats['antrean_menunggu'] }}</p>
                    </div>
                    <div class="card p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-body-sm text-on-surface-variant">{{ __('Selesai Bulan Ini') }}</span>
                            <span class="material-symbols-outlined text-[20px] text-success" aria-hidden="true">check_circle</span>
                        </div>
                        <p class="tnum mt-2 text-display font-bold">{{ $stats['selesai_oleh_saya_bulan_ini'] }}</p>
                    </div>
                </section>

                {{-- ===== Antrean Saya ===== --}}
                <section class="card p-6" aria-label="{{ __('Antrean Saya') }}">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-title-md font-semibold">{{ __('Antrean Saya') }}</h2>
                        <span class="rounded-full bg-primary-container px-3 py-1 text-label-md font-semibold text-on-primary-container">{{ $antreanAktifTotal }} {{ __('Pekerjaan') }}</span>
                        <a href="{{ route('teknisi.queue') }}" wire:navigate class="ml-auto text-label-lg font-semibold text-primary-bright hover:underline">{{ __('Semua Antrean') }}</a>
                    </div>
                    <div class="mt-4 overflow-x-auto">
                        <table class="tbl">
                            <caption class="sr-only">{{ __('Daftar antrean service aktif urut FCFS') }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('Nomor Antrean') }}</th>
                                    <th scope="col">{{ __('Produk') }}</th>
                                    <th scope="col">{{ __('Customer') }}</th>
                                    <th scope="col">{{ __('Status') }}</th>
                                    <th scope="col">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($antreanSaya as $s)
                                    @php $st = $s->status instanceof \BackedEnum ? $s->status->value : $s->status; @endphp
                                    <tr>
                                        <td class="tnum font-bold {{ $st === 'progress' ? 'text-amber' : '' }}">#{{ str_pad($s->queue_number, 3, '0', STR_PAD_LEFT) }}</td>
                                        <td data-label="{{ __('Produk') }}">{{ $s->product?->name }}</td>
                                        <td data-label="{{ __('Customer') }}">{{ $s->customer?->name }}</td>
                                        <td data-label="{{ __('Status') }}">
                                            @if ($st === 'progress')
                                                <span class="badge-progress"><span class="size-1.5 rounded-full bg-primary-bright" aria-hidden="true"></span>Progress</span>
                                            @elseif ($st === 'on_hold')
                                                <span class="badge-onhold"><span class="size-1.5 rounded-full bg-amber" aria-hidden="true"></span>On-Hold</span>
                                            @else
                                                <span class="badge-waiting"><span class="size-1.5 rounded-full bg-outline" aria-hidden="true"></span>Waiting</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($st === 'waiting')
                                                <a href="{{ route('teknisi.work', $s) }}" wire:navigate class="btn btn-outline btn-sm">{{ __('Mulai') }}</a>
                                            @elseif ($st === 'progress')
                                                @if ($s->technician_id === $user->id || $s->technician_id === null)
                                                    <a href="{{ route('teknisi.work', $s) }}" wire:navigate class="btn btn-primary btn-sm">{{ __('Selesaikan') }}</a>
                                                @else
                                                    <a href="{{ route('teknisi.work', $s) }}" wire:navigate class="btn btn-dark btn-sm">{{ __('Detail') }}</a>
                                                @endif
                                            @else
                                                <a href="{{ route('teknisi.work', $s) }}" wire:navigate class="btn btn-dark btn-sm">{{ __('Lanjutkan') }}</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-on-surface-variant">{{ __('Antrean kosong — belum ada barang yang diterima.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            {{-- ===== Rail kanan Teknisi ===== --}}
            <aside class="flex min-w-0 flex-col gap-6">
                <section class="card p-5" aria-label="{{ __('Ringkasan') }}">
                    <h2 class="text-title-md font-semibold">{{ __('Ringkasan') }}</h2>
                    <div class="mt-4 flex flex-col gap-4">
                        <div class="flex items-center gap-3">
                            <span class="icon-box ib-orange-tint size-10 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">construction</span></span>
                            <span class="min-w-0 flex-1"><span class="block text-body-sm text-on-surface-variant">{{ __('Sedang Dikerjakan') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['sedang_saya_kerjakan'] }}</span></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="icon-box ib-amber-tint size-10 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">hourglass_top</span></span>
                            <span class="min-w-0 flex-1"><span class="block text-body-sm text-on-surface-variant">{{ __('Antrean Menunggu') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['antrean_menunggu'] }}</span></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="icon-box ib-amber-tint size-10 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">pause_circle</span></span>
                            <span class="min-w-0 flex-1"><span class="block text-body-sm text-on-surface-variant">{{ __('Ditahan (On-Hold)') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['ditahan'] }}</span></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="icon-box ib-green-tint size-10 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span></span>
                            <span class="min-w-0 flex-1"><span class="block text-body-sm text-on-surface-variant">{{ __('Selesai Bulan Ini') }}</span><span class="tnum block text-headline-md font-bold">{{ $stats['selesai_oleh_saya_bulan_ini'] }}</span></span>
                        </div>
                    </div>
                    <a href="{{ route('teknisi.queue') }}" wire:navigate class="mt-5 flex items-center justify-center gap-2 rounded-full border border-outline-variant py-2.5 text-title-sm font-semibold hover:bg-surface-elevated">{{ __('Lihat Antrean') }}<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
                </section>

                <section class="card p-5" aria-label="{{ __('Aktivitas Terbaru') }}">
                    <div class="flex items-center justify-between">
                        <h2 class="text-title-md font-semibold">{{ __('Aktivitas Terbaru') }}</h2>
                    </div>
                    <ul class="mt-4 flex flex-col gap-4">
                        @forelse ($aktivitas as $a)
                            <li class="flex items-start gap-3">
                                <span class="icon-box {{ $a['tint'] }} size-9 shrink-0 rounded-full"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $a['ikon'] }}</span></span>
                                <span class="min-w-0 flex-1"><span class="block text-body-sm">{{ $a['teks'] }}</span><span class="block text-label-md text-on-surface-variant">{{ $a['waktu'] }}</span></span>
                            </li>
                        @empty
                            <li class="text-body-sm text-on-surface-variant">{{ __('Belum ada aktivitas tercatat.') }}</li>
                        @endforelse
                    </ul>
                </section>
            </aside>
        </div>
    @endif
</div>
