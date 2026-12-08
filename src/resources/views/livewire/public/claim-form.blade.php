<div class="mx-auto max-w-107.5 px-4 pb-10">
    <header class="flex items-center py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('logo-asiabaut.svg') }}" alt="{{ __('Logo Asia Baut') }}" class="size-9">
            <span class="font-bold tracking-wide">{{ __('ASIA BAUT') }}</span>
        </a>
        <span class="ml-auto inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface-elevated px-3 py-1.5 text-label-md text-on-surface-variant"><span class="material-symbols-outlined text-[14px] text-amber" aria-hidden="true">receipt_long</span>{{ __('Form Klaim') }}</span>
    </header>

    <main>
        @php
            $sisaBulanKlaim = $warrantyActive ? max(0, (int) now()->diffInMonths($product->warrantyEndsAt())) : 0;
            $qrAktif = $product->is_active;
        @endphp

        <div class="card flex items-center gap-3.5 p-4">
            <span class="block w-11 flex-none overflow-hidden rounded-xl bg-white p-1 [&>svg]:h-auto [&>svg]:w-full" role="img" aria-label="{{ __('QR Code produk ini') }}">{!! $qrSvg !!}</span>
            <div class="min-w-0">
                <p class="truncate font-semibold text-body-md">{{ $product->name }} — {{ $product->code }}</p>
                @if (! $qrAktif)
                    <span class="badge badge-menunggu mt-1">{{ __('QR Belum Diaktifkan') }}</span>
                @elseif ($warrantyActive)
                    <span class="badge badge-aktif-solid mt-1">{{ __('Garansi Aktif — Sisa :n bulan', ['n' => $sisaBulanKlaim]) }}</span>
                @else
                    <span class="badge badge-habis-solid mt-1">{{ __('Garansi Habis') }}</span>
                @endif
            </div>
        </div>

        @if (! $qrAktif)
            <section class="card mt-5 p-5" aria-label="{{ __('QR belum diaktifkan') }}">
                <div class="flex items-start gap-3.5">
                    <span class="icon-box ib-amber-tint size-11 flex-none rounded-2xl"><span class="material-symbols-outlined" aria-hidden="true">power_settings_new</span></span>
                    <div>
                        <h1 class="font-bold">{{ __('QR Produk Ini Belum Diaktifkan') }}</h1>
                        <p class="mt-1 text-body-sm leading-relaxed text-on-surface-variant">{{ __('Klaim garansi baru dapat diajukan setelah toko mengaktifkan QR ini saat produk pertama kali dibeli.') }}</p>
                        <a href="{{ route('produk.show', $product->qr_token) }}" class="btn btn-dark mt-4">{{ __('← Kembali ke Info Produk') }}</a>
                    </div>
                </div>
            </section>
        @else
        <h1 class="mt-5 text-[24px] font-bold">{{ __('Ajukan Klaim Garansi') }}</h1>
        <p class="mt-1.5 text-body-md leading-relaxed text-on-surface-variant">{{ __('Isi data di bawah ini. Data hanya dipakai Admin untuk validasi garansi.') }}</p>

        @if ($submitted)
            <div class="card mt-5 p-5">
                <div class="flex flex-col items-center gap-3 py-2 text-center">
                    <span class="icon-box ib-green-tint size-14 rounded-full"><span class="material-symbols-outlined text-[28px]" aria-hidden="true">check_circle</span></span>
                    <p class="text-headline-md font-bold text-success">{{ __('Klaim Terkirim') }}</p>
                    <p class="text-body-md leading-relaxed text-on-surface-variant">{{ __('Terima kasih. Klaim Anda akan divalidasi oleh admin toko. Setelah disetujui, bawa atau kirim produk Anda ke toko — antrean service dimulai saat produk kami terima secara fisik.') }}</p>
                    <p class="text-body-md leading-relaxed text-on-surface-variant">{{ __('Pantau statusnya kapan saja dengan men-scan kembali QR pada produk Anda.') }}</p>
                    <a href="{{ route('produk.show', $product->qr_token) }}" class="btn btn-primary mt-2 w-full py-3!">{{ __('Lihat Info Produk') }}</a>
                </div>
            </div>
        @elseif (! $warrantyActive)
            <div class="card mt-5 p-5" style="border-color:color-mix(in srgb, var(--color-error) 40%, transparent)">
                <p class="flex items-start gap-2.5 text-body-md font-medium leading-relaxed text-error">
                    <span class="material-symbols-outlined shrink-0 text-[20px]" aria-hidden="true">error</span>
                    {{ __('Masa garansi produk ini sudah berakhir (:tanggal), sehingga klaim garansi tidak dapat diajukan. Silakan hubungi toko untuk opsi service berbayar.', ['tanggal' => $product->warrantyEndsAt()->format('d M Y')]) }}
                </p>
            </div>
        @else
            <form wire:submit="submit" class="card mt-5 flex flex-col gap-4 p-5">
                @error('product')
                    <p class="flex items-center gap-2 rounded-2xl border border-error/60 bg-surface px-4 py-3 text-body-sm font-medium text-error" role="alert"><span class="material-symbols-outlined shrink-0 text-[18px]" aria-hidden="true">error</span>{{ $message }}</p>
                @enderror

                <div>
                    <label for="kf-nama" class="mb-1.5 block text-label-md font-semibold">{{ __('Nama Anda') }} <span class="text-error">*</span></label>
                    <input id="kf-nama" type="text" wire:model="name" placeholder="{{ __('Nama sesuai nota pembelian') }}" class="input py-2.5! @error('name') input-error @enderror" autocomplete="name">
                    @error('name') <p class="mt-1.5 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kf-hp" class="mb-1.5 block text-label-md font-semibold">{{ __('Nomor HP / WhatsApp') }} <span class="text-error">*</span></label>
                    <input id="kf-hp" type="tel" wire:model="phone" placeholder="08xxxxxxxxxx" class="input py-2.5! @error('phone') input-error @enderror" autocomplete="tel">
                    <p class="mt-1.5 text-label-md text-on-surface-variant">{{ __('Dipakai untuk mengenali Anda dan menghubungi Anda soal service ini.') }}</p>
                    @error('phone') <p class="mt-1.5 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kf-email" class="mb-1.5 block text-label-md font-semibold">{{ __('Email (opsional)') }}</label>
                    <input id="kf-email" type="email" wire:model="email" placeholder="nama@contoh.com" class="input py-2.5! @error('email') input-error @enderror" autocomplete="email">
                    @error('email') <p class="mt-1.5 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kf-alamat" class="mb-1.5 block text-label-md font-semibold">{{ __('Alamat (opsional)') }}</label>
                    <textarea id="kf-alamat" rows="2" wire:model="address" placeholder="{{ __('Berguna bila produk dikirim kembali lewat ekspedisi setelah selesai.') }}" class="input @error('address') input-error @enderror"></textarea>
                    @error('address') <p class="mt-1.5 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kf-order" class="mb-1.5 block text-label-md font-semibold">{{ __('ID Pesanan / Nomor Nota') }}</label>
                    <input id="kf-order" type="text" wire:model="order_id" placeholder="{{ __('Contoh: INV/2026/03/001') }}" class="input py-2.5! @error('order_id') input-error @enderror">
                    <p class="mt-1.5 text-label-md text-on-surface-variant">{{ __('Untuk pembelian lewat marketplace. Kosongkan bila beli langsung di toko.') }}</p>
                    @error('order_id') <p class="mt-1.5 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kf-keluhan" class="mb-1.5 block text-label-md font-semibold">{{ __('Keluhan / Kerusakan') }} <span class="text-error">*</span></label>
                    <textarea id="kf-keluhan" rows="3" wire:model="issue_description" placeholder="{{ __('Ceritakan kerusakan produk Anda serinci mungkin...') }}" class="input @error('issue_description') input-error @enderror"></textarea>
                    @error('issue_description') <p class="mt-1.5 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <span class="mb-1.5 block text-label-md font-semibold" id="lbl-bukti">{{ __('Bukti Pembelian') }} <span class="text-error">*</span></span>
                    <label for="kf-bukti" class="block cursor-pointer rounded-2xl border border-dashed border-primary-bright/60 bg-primary-container/40 px-4 py-5 text-center" aria-labelledby="lbl-bukti">
                        <span class="icon-box ib-orange-tint mx-auto size-11 rounded-full"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">upload_file</span></span>
                        <span class="mt-2 block font-semibold text-body-md">{{ __('Unggah Bukti Pembelian') }}</span>
                        <span class="mt-0.5 block text-label-md text-on-surface-variant">{{ __('Foto nota toko / invoice marketplace — JPG/PNG/WebP/PDF, maks. 5 MB') }}</span>
                        @if ($purchase_proof)
                            <span class="mt-2 block truncate text-label-md font-semibold text-amber">{{ $purchase_proof->getClientOriginalName() }}</span>
                        @endif
                    </label>
                    <input id="kf-bukti" type="file" wire:model="purchase_proof" class="sr-only" accept=".jpg,.jpeg,.png,.webp,.pdf">
                    <div wire:loading wire:target="purchase_proof" class="mt-1.5 text-label-md text-on-surface-variant">{{ __('Mengunggah...') }}</div>
                    @error('purchase_proof') <p class="mt-1.5 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                    @if ($purchase_proof && str_starts_with($purchase_proof->getMimeType(), 'image/'))
                        <img src="{{ $purchase_proof->temporaryUrl() }}" alt="{{ __('Pratinjau bukti pembelian') }}" class="mt-3 max-h-48 rounded-2xl ring-1 ring-outline-variant">
                    @endif
                </div>

                <div>
                    <span class="mb-1.5 block text-label-md font-semibold" id="lbl-video">{{ __('Video Unboxing') }}</span>
                    <label for="kf-video" class="block cursor-pointer rounded-2xl border border-dashed border-outline-variant bg-surface px-4 py-5 text-center" aria-labelledby="lbl-video">
                        <span class="icon-box ib-dark mx-auto size-11 rounded-full"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">videocam</span></span>
                        <span class="mt-2 block font-semibold text-body-md">{{ __('Unggah Video Unboxing') }}</span>
                        <span class="mt-0.5 block text-label-md text-on-surface-variant">{{ __('Opsional, membantu validasi — MP4/MOV/WebM, maks. 20 MB') }}</span>
                        @if ($unboxing_video)
                            <span class="mt-2 block truncate text-label-md font-semibold text-amber">{{ $unboxing_video->getClientOriginalName() }}</span>
                        @endif
                    </label>
                    <input id="kf-video" type="file" wire:model="unboxing_video" class="sr-only" accept=".mp4,.mov,.webm">
                    <div wire:loading wire:target="unboxing_video" class="mt-1.5 text-label-md text-on-surface-variant">{{ __('Mengunggah...') }}</div>
                    @error('unboxing_video') <p class="mt-1.5 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div class="info-amber">
                    <span class="material-symbols-outlined shrink-0 text-[18px] text-amber" aria-hidden="true">info</span>
                    <p>{{ __('Setelah klaim disetujui, bawa barang ke toko. Nomor antrean baru dibuat saat barang diterima fisik oleh Admin.') }}</p>
                </div>

                <button type="submit" class="btn btn-primary w-full py-3.5! text-[15px]">
                    <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>{{ __('Kirim Klaim') }}</span>
                    <span wire:loading wire:target="submit">{{ __('Mengirim...') }}</span>
                </button>
            </form>
        @endif

        <a href="{{ route('produk.show', $product->qr_token) }}" class="mt-4 block text-center text-body-sm font-medium text-primary-bright">{{ __('← Kembali ke halaman produk') }}</a>
        @endif
    </main>
</div>
