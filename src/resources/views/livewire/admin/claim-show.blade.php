<div>
    @php
        $produk = $claim->product;
        $cst = $claim->status->value;
        $gAktif = $produk->warrantyIsActive();
        $sisaBulan = $gAktif ? (int) now()->diffInMonths($produk->warrantyEndsAt()) : 0;
        $disk = \Illuminate\Support\Facades\Storage::disk('local');
        $proofExists = $claim->purchase_proof_path && $disk->exists($claim->purchase_proof_path);
        $proofIsImage = $proofExists && str_starts_with($disk->mimeType($claim->purchase_proof_path) ?: '', 'image/');
        $proofSize = $proofExists ? $disk->size($claim->purchase_proof_path) : 0;
        $ukuran = fn ($bytes) => $bytes >= 1048576
            ? number_format($bytes / 1048576, 1, ',', '.').' MB'
            : number_format(max(1, (int) round($bytes / 1024))).' KB';
        $videoExists = $claim->unboxing_video_path && $disk->exists($claim->unboxing_video_path);
    @endphp

    <div class="mt-2">
        <a href="{{ route('admin.claims.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-label-lg font-semibold text-primary-bright hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>{{ __('Kembali ke Klaim') }}</a>
    </div>

    <x-flash-toast />

    <div class="mt-3 flex flex-wrap items-center gap-3">
        <h1 class="text-headline-lg font-bold">{{ __('Detail Klaim KLM-:id', ['id' => str_pad($claim->id, 3, '0', STR_PAD_LEFT)]) }}</h1>
        <span class="badge {{ $cst === 'menunggu' ? 'badge-menunggu' : ($cst === 'disetujui' ? 'badge-disetujui' : 'badge-ditolak') }}"><span class="dot"></span>{{ $claim->status->label() }}</span>
    </div>
    <p class="mt-1 text-body-md text-on-surface-variant">{{ __('Diajukan :waktu oleh customer lewat scan QR produk.', ['waktu' => $claim->created_at->format('d M Y, H.i')]) }}</p>

    <div class="mt-6 grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_370px]">
        <div class="flex min-w-0 flex-col gap-6">
            <section class="card p-6" aria-label="{{ __('Produk yang diklaim') }}">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-title-md font-semibold">{{ __('Produk yang Diklaim') }}</h2>
                    <a href="{{ route('admin.products.show', $produk) }}" wire:navigate class="chip-link">{{ __('Lihat Produk') }}<span class="material-symbols-outlined text-[14px]" aria-hidden="true">open_in_new</span></a>
                </div>
                <div class="inset mt-4 flex items-center gap-4 p-4">
                    <span class="icon-box ib-amber-tint size-12 rounded-full"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">construction</span></span>
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $produk->name }}</p>
                        <p class="text-label-md"><span class="text-on-surface-variant">{{ __('Kode:') }}</span> <span class="font-semibold text-amber">{{ $produk->code }}</span> <span class="text-on-surface-variant">• {{ __('Merek:') }} {{ $produk->brand ?? '-' }}</span></p>
                    </div>
                    <span class="ml-auto block w-12 flex-none overflow-hidden rounded-lg bg-white p-1 [&>svg]:h-auto [&>svg]:w-full">{!! $qrSvg !!}</span>
                </div>
            </section>

            <section class="card p-6" aria-label="{{ __('Data pengajuan customer') }}">
                <h2 class="text-title-md font-semibold">{{ __('Data Pengajuan Customer') }}</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Nama') }}</p><p class="mt-0.5 font-semibold">{{ $claim->customer->name }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Nomor HP') }}</p><p class="tnum mt-0.5 font-semibold">{{ $claim->customer->phone }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Email') }}</p><p class="mt-0.5 font-semibold">{{ $claim->customer->email ?? '-' }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Alamat') }}</p><p class="mt-0.5 font-semibold">{{ $claim->customer->address ?? '-' }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Tanggal Pembelian') }}</p><p class="tnum mt-0.5 font-semibold">{{ $produk->purchase_date->format('d M Y') }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('ID Pesanan / Nota') }}</p><p class="mt-0.5 font-semibold text-amber">{{ $claim->order_id ?? '-' }}</p></div>
                    <div class="inset p-4 sm:col-span-2"><p class="text-body-md leading-relaxed"><span class="font-semibold text-amber">{{ __('Keluhan:') }}</span> {{ $claim->issue_description }}</p></div>
                </div>
            </section>

            <section class="card p-6" aria-label="{{ __('Bukti dari customer') }}">
                <h2 class="text-title-md font-semibold">{{ __('Bukti dari Customer') }}</h2>
                <div class="mt-4 grid gap-4 *:min-w-0 lg:grid-cols-2">
                    <div class="inset p-4">
                        @if ($proofIsImage)
                            <img src="{{ route('admin.claims.berkas', [$claim, 'bukti']) }}" alt="{{ __('Bukti pembelian') }}" class="max-h-64 w-full rounded-xl object-cover">
                        @else
                            <div class="flex aspect-4/3 flex-col items-center justify-center gap-2 rounded-xl bg-surface-elevated p-4 text-center">
                                <span class="material-symbols-outlined text-[32px] text-on-surface-variant" aria-hidden="true">receipt_long</span>
                                <span class="max-w-52 break-all text-label-md text-on-surface-variant">{{ basename($claim->purchase_proof_path) }}</span>
                            </div>
                        @endif
                        <p class="mt-3 font-semibold">{{ $proofIsImage ? __('Foto Nota / Invoice') : __('Berkas Bukti Pembelian') }}</p>
                        <p class="flex min-w-0 items-baseline gap-2 text-body-sm text-on-surface-variant"><span class="min-w-0 truncate">{{ basename($claim->purchase_proof_path) }}</span><span class="shrink-0">• {{ $ukuran($proofSize) }}</span></p>
                        <a href="{{ route('admin.claims.berkas', [$claim, 'bukti']) }}" target="_blank" rel="noopener" class="btn btn-dark btn-sm mt-2"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">search</span>{{ __('Lihat Ukuran Penuh') }}</a>
                    </div>
                    @if ($videoExists)
                        <div class="inset p-4">
                            <video controls class="aspect-video w-full rounded-xl bg-surface-elevated object-contain" src="{{ route('admin.claims.berkas', [$claim, 'unboxing']) }}"></video>
                            <p class="mt-3 font-semibold">{{ __('Video Unboxing') }}</p>
                            <p class="flex min-w-0 items-baseline gap-2 text-body-sm text-on-surface-variant"><span class="min-w-0 truncate">{{ basename($claim->unboxing_video_path) }}</span><span class="shrink-0">• {{ $ukuran($disk->size($claim->unboxing_video_path)) }}</span></p>
                        </div>
                    @else
                        <div class="inset p-4">
                            <div class="flex aspect-video flex-col items-center justify-center gap-2 rounded-xl bg-surface-elevated p-4 text-center">
                                <span class="material-symbols-outlined text-[32px] text-on-surface-variant" aria-hidden="true">videocam_off</span>
                                <span class="text-label-md text-on-surface-variant">{{ __('Tidak ada video unboxing') }}</span>
                            </div>
                            <p class="mt-3 font-semibold">{{ __('Video Unboxing') }}</p>
                            <p class="text-body-sm text-on-surface-variant">{{ __('Customer tidak melampirkan video (opsional).') }}</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <div class="flex flex-col gap-6">
            <section class="card p-5" aria-label="{{ __('Checklist validasi garansi') }}">
                <h2 class="text-title-sm font-semibold">{{ __('Checklist Validasi Garansi') }}</h2>
                <div class="inset mt-3 p-4">
                    <ul class="flex flex-col gap-2.5 text-body-md">
                        <li class="flex items-center gap-2">
                            @if ($gAktif)
                                <span class="material-symbols-outlined text-[18px] text-success" aria-hidden="true">check_circle</span><span>{{ __('Garansi masih aktif ✓ — Sisa :n bulan', ['n' => $sisaBulan]) }}</span>
                            @else
                                <span class="material-symbols-outlined text-[18px] text-error" aria-hidden="true">cancel</span><span>{{ __('Garansi sudah berakhir ✗') }}</span>
                            @endif
                        </li>
                        <li class="flex items-center gap-2">
                            @if ($proofExists)
                                <span class="material-symbols-outlined text-[18px] text-success" aria-hidden="true">check_circle</span><span>{{ __('Bukti pembelian terlampir ✓') }}</span>
                            @else
                                <span class="material-symbols-outlined text-[18px] text-error" aria-hidden="true">cancel</span><span>{{ __('Bukti pembelian tidak ditemukan ✗') }}</span>
                            @endif
                        </li>
                        <li class="flex items-center gap-2">
                            @if ($videoExists)
                                <span class="material-symbols-outlined text-[18px] text-success" aria-hidden="true">check_circle</span><span>{{ __('Video unboxing terlampir ✓') }}</span>
                            @else
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant" aria-hidden="true">info</span><span class="text-on-surface-variant">{{ __('Video unboxing tidak dilampirkan (opsional)') }}</span>
                            @endif
                        </li>
                        <li class="flex items-center gap-2">
                            @if ($claim->order_id)
                                <span class="material-symbols-outlined text-[18px] text-success" aria-hidden="true">check_circle</span><span>{{ __('ID pesanan / nota terisi ✓') }}</span>
                            @else
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant" aria-hidden="true">info</span><span class="text-on-surface-variant">{{ __('ID pesanan / nota tidak diisi (opsional)') }}</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </section>

            @if ($cst === 'menunggu')
                <section class="card-brand-border p-5" aria-label="{{ __('Keputusan validasi') }}">
                    <h2 class="text-title-md font-semibold">{{ __('Keputusan Validasi') }}</h2>
                    <label for="catatan-admin" class="mt-3 block text-label-md text-on-surface-variant">{{ __('Catatan Admin (wajib jika ditolak)') }}</label>
                    <textarea id="catatan-admin" rows="3" wire:model="rejection_reason" placeholder="{{ __('Tulis alasan atau catatan validasi...') }}" class="input mt-2 @error('rejection_reason') input-error @enderror" @error('rejection_reason') aria-invalid="true" @enderror></textarea>
                    @error('rejection_reason') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                    <div class="mt-4 flex flex-col gap-3">
                        <x-confirm-action action="approve" title="{{ __('Setujui Klaim?') }}" message="{{ __('Setujui klaim ini? Data service akan dibuat untuk produk ini.') }}" confirm-label="{{ __('Setujui Klaim') }}" icon="check" class="btn btn-primary w-full py-3!"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span>{{ __('Setujui Klaim') }}</x-confirm-action>
                        <button type="button" wire:click="reject" class="btn w-full py-3!" style="border:1px solid rgb(239 68 68 / .5);color:var(--color-error)"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>{{ __('Tolak Klaim') }}</button>
                    </div>
                </section>
            @elseif ($cst === 'disetujui')
                <section class="rounded-xl2 border border-success/40 bg-surface-card p-5" aria-label="{{ __('Status disetujui') }}">
                    <div class="flex items-center gap-3">
                        <span class="icon-box ib-green-tint size-10 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span></span>
                        <div>
                            <p class="text-label-sm text-on-surface-variant">{{ __('Divalidasi oleh :nama — :waktu', ['nama' => $claim->validator?->name ?? '-', 'waktu' => $claim->validated_at?->format('d M Y H:i')]) }}</p>
                            <p class="font-bold text-success">{{ __('Klaim Disetujui — Data service dibuat') }}</p>
                        </div>
                    </div>
                    @if ($claim->service)
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('admin.services.show', $claim->service) }}" wire:navigate class="btn btn-primary btn-sm">{{ __('Terima Barang') }}</a>
                            <a href="{{ route('admin.services.index') }}" wire:navigate class="btn btn-dark btn-sm">{{ __('Lihat Antrean') }}</a>
                        </div>
                    @endif
                </section>
            @else
                <section class="rounded-xl2 border border-error/40 bg-surface-card p-5" aria-label="{{ __('Status ditolak') }}">
                    <div class="flex items-center gap-3">
                        <span class="icon-box ib-red-tint size-10 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">cancel</span></span>
                        <div>
                            <p class="text-label-sm text-on-surface-variant">{{ __('Divalidasi oleh :nama — :waktu', ['nama' => $claim->validator?->name ?? '-', 'waktu' => $claim->validated_at?->format('d M Y H:i')]) }}</p>
                            <p class="font-bold text-error">{{ __('Klaim Ditolak') }}</p>
                        </div>
                    </div>
                    @if ($claim->rejection_reason)
                        <div class="inset mt-4 p-3"><p class="text-body-sm text-on-surface-variant">{{ __('Alasan penolakan: :alasan', ['alasan' => $claim->rejection_reason]) }}</p></div>
                    @endif
                </section>
            @endif

            <div class="info-amber">
                <span class="material-symbols-outlined shrink-0 text-[18px] text-amber" aria-hidden="true">info</span>
                <p>{{ __('Klaim yang disetujui akan dibuatkan data service. Nomor antrean baru dibuat saat barang diterima fisik di toko — bukan saat klaim disetujui.') }}</p>
            </div>

            <section class="card p-5" aria-label="{{ __('Riwayat klaim ini') }}">
                <h2 class="text-title-sm font-semibold">{{ __('Riwayat Klaim Ini') }}</h2>
                <div class="mt-4 flex flex-col gap-4">
                    <div class="flex gap-3">
                        <span class="mt-1.5 size-2.5 flex-none rounded-full bg-success" aria-hidden="true"></span>
                        <div>
                            <p class="tnum text-label-sm text-on-surface-variant">{{ $claim->created_at->format('d M H.i') }}</p>
                            <p class="text-body-md">{{ __('Klaim diajukan customer') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <span class="mt-1.5 size-2.5 flex-none rounded-full bg-success" aria-hidden="true"></span>
                        <div>
                            <p class="tnum text-label-sm text-on-surface-variant">{{ $claim->created_at->format('d M H.i') }}</p>
                            <p class="text-body-md">{{ __('Bukti diterima sistem') }}</p>
                        </div>
                    </div>
                    @if ($claim->validated_at)
                        <div class="flex gap-3">
                            <span class="mt-1.5 size-2.5 flex-none rounded-full {{ $cst === 'disetujui' ? 'bg-success' : 'bg-error' }}" aria-hidden="true"></span>
                            <div>
                                <p class="tnum text-label-sm text-on-surface-variant">{{ $claim->validated_at->format('d M H.i') }}</p>
                                <p class="text-body-md">{{ $cst === 'disetujui' ? __('Klaim disetujui oleh :nama', ['nama' => $claim->validator?->name ?? '-']) : __('Klaim ditolak oleh :nama', ['nama' => $claim->validator?->name ?? '-']) }}</p>
                            </div>
                        </div>
                    @else
                        <div class="flex gap-3">
                            <span class="mt-1.5 size-2.5 flex-none rounded-full bg-amber" aria-hidden="true"></span>
                            <div>
                                <p class="text-label-sm font-semibold text-amber">{{ __('Menunggu') }}</p>
                                <p class="text-body-md">{{ __('Validasi Admin') }}</p>
                            </div>
                        </div>
                    @endif
                    @if ($claim->service)
                        <div class="flex gap-3">
                            <span class="mt-1.5 size-2.5 flex-none rounded-full {{ $claim->service->received_at ? 'bg-success' : 'bg-amber' }}" aria-hidden="true"></span>
                            <div>
                                @if ($claim->service->received_at)
                                    <p class="tnum text-label-sm text-on-surface-variant">{{ $claim->service->received_at->format('d M H.i') }}</p>
                                    <p class="text-body-md">{{ __('Barang diterima — Nomor antrean :n', ['n' => str_pad($claim->service->queue_number, 3, '0', STR_PAD_LEFT)]) }}</p>
                                @else
                                    <p class="text-label-sm font-semibold text-amber">{{ __('Menunggu') }}</p>
                                    <p class="text-body-md">{{ __('Penerimaan barang di toko') }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</div>
