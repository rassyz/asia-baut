<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark" data-theme="dark">
    <head>
        <script>
            (function () {
                try {
                    var t = localStorage.getItem('asiabaut-theme');
                    var d = (t === 'light' || t === 'dark') ? t : (t === 'system' ? (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark') : 'dark');
                    document.documentElement.dataset.theme = d;
                    document.documentElement.classList.toggle('dark', d === 'dark');
                } catch (e) {}
            })();
        </script>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-surface font-sans text-on-surface antialiased">
        <header class="sticky top-0 z-50 border-b border-outline-variant bg-surface">
            <div class="mx-auto flex max-w-7xl items-center px-6 pb-4 pt-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="icon-box size-10 rounded-full bg-primary"><svg viewBox="0 0 24 24" class="size-5 text-white" fill="currentColor" aria-hidden="true"><path d="M12.7 2.3 21 6.6v10.8l-8.3 4.3-8.3-4.3V6.6L12.7 2.3Zm-.7 4.2a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 3a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z"/></svg></span>
                <span><span class="block text-[15px] font-bold tracking-wide">{{ __('ASIA BAUT') }}</span><span class="block text-[11px] text-on-surface-variant">{{ __('CV Asia Baut') }}</span></span>
            </a>
            <nav class="ml-auto flex items-center gap-8" aria-label="{{ __('Navigasi publik') }}">
                <a href="#cara-kerja" class="hidden text-body-md text-on-surface-variant hover:text-on-surface sm:block">{{ __('Cara Kerja') }}</a>
                <a href="#lacak" class="hidden text-body-md text-on-surface-variant hover:text-on-surface sm:block">{{ __('Lacak Status') }}</a>
                <a href="#tentang" class="hidden text-body-md text-on-surface-variant hover:text-on-surface sm:block">{{ __('Tentang') }}</a>
                @auth
                    <a href="{{ route('dashboard') }}" wire:navigate class="btn btn-dark py-2!"><span class="material-symbols-outlined text-[18px] text-amber" aria-hidden="true">dashboard</span>{{ __('Dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" wire:navigate class="btn btn-dark py-2!"><span class="material-symbols-outlined text-[18px] text-amber" aria-hidden="true">login</span>{{ __('Masuk') }}</a>
                @endauth
            </nav>
            </div>
        </header>

        <main>
            <section id="lacak" class="scroll-mt-28 mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 pb-16 pt-12 lg:grid-cols-2">
                <div class="reveal">
                    <span class="inline-flex items-center gap-2 rounded-full border border-primary/40 bg-primary-container px-3.5 py-1.5 text-label-md font-semibold text-amber"><span class="size-2 rounded-full bg-primary-bright"></span>{{ __('Service Perkakas Bergaransi') }}</span>
                    <h1 class="mt-5 text-display font-bold leading-[1.15]">{{ __('Lacak Status Service Perkakas Anda') }}</h1>
                    <p class="mt-4 max-w-md leading-relaxed text-on-surface-variant">{{ __('Scan QR Code pada produk Anda untuk melihat garansi, mengajukan klaim, dan memantau antrean service — tanpa perlu membuat akun.') }}</p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="#cara-kerja" class="btn btn-primary px-6! py-3!">{{ __('Cara Kerjanya') }}<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_downward</span></a>
                        @guest
                            <a href="{{ route('login') }}" wire:navigate class="btn btn-outline-amber px-6! py-3!">{{ __('Masuk') }}</a>
                        @endguest
                    </div>
                </div>

                <div class="card-brand-border reveal reveal-1 p-6" aria-label="{{ __('Contoh tampilan pelacakan QR') }}">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-elevated px-2.5 py-1 text-label-md text-on-surface-variant"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">visibility</span>{{ __('Contoh') }}</span>
                        <span class="text-body-sm text-on-surface-variant">{{ __('Tampilan Pelacakan QR') }}</span>
                        <span class="badge badge-progress ml-auto"><span class="dot"></span>{{ __('Dikerjakan') }}</span>
                    </div>
                    <div class="mt-5 flex flex-wrap items-center gap-4">
                        <span class="icon-box size-16 flex-none rounded-2xl ib-amber-tint"><span class="material-symbols-outlined text-[28px]" aria-hidden="true">construction</span></span>
                        <div class="min-w-44">
                            <p class="text-label-sm text-on-surface-variant">{{ __('Unit Perkakas') }}</p>
                            <h3 class="text-[20px] font-bold leading-snug">{{ __('Produk Anda') }}</h3>
                            <p class="text-body-sm text-on-surface-variant">{{ __('Urutan FCFS dihitung saat barang diterima') }}</p>
                        </div>
                        <div class="ml-auto rounded-2xl bg-primary-container px-5 py-3 text-center"><p class="text-label-sm text-on-primary-container">{{ __('Nomor Antrean') }}</p><p class="tnum text-[32px] font-bold leading-none text-amber">007</p></div>
                    </div>
                    <div class="inset mt-5 flex items-start px-4 py-4">
                        <div class="flex flex-col items-center gap-1.5"><span class="icon-box ib-green-tint size-9 rounded-full"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span></span><span class="text-label-md">{{ __('Diterima') }}</span></div>
                        <div class="mx-2 mt-4.5 h-0.5 flex-1 rounded bg-success"></div>
                        <div class="flex flex-col items-center gap-1.5"><span class="icon-box ib-green-tint size-9 rounded-full"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span></span><span class="text-label-md">{{ __('Dalam Antrean') }}</span></div>
                        <div class="mx-2 mt-4.5 h-0.5 flex-1 rounded bg-primary-bright"></div>
                        <div class="flex flex-col items-center gap-1.5"><span class="icon-box size-9 rounded-full border border-amber/50 bg-primary-container text-amber"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">construction</span></span><span class="text-label-md font-semibold text-amber">{{ __('Dikerjakan') }}</span></div>
                        <div class="mx-2 mt-4.5 h-0.5 flex-1 rounded bg-outline-variant"></div>
                        <div class="flex flex-col items-center gap-1.5"><span class="icon-box size-9 rounded-full bg-surface-elevated text-on-surface-variant"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">inventory_2</span></span><span class="text-label-md text-on-surface-variant">{{ __('Selesai') }}</span></div>
                    </div>
                </div>
            </section>

            <section id="cara-kerja" class="scroll-mt-24 border-t border-outline-variant">
                <div class="mx-auto max-w-7xl px-6 py-14">
                    <h2 class="text-headline-lg font-bold">{{ __('Cara Kerjanya') }}</h2>
                    <p class="mt-2 max-w-md text-on-surface-variant">{{ __('Empat langkah sederhana untuk mengecek garansi dan memantau perbaikan perkakas Anda di CV Asia Baut.') }}</p>
                    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div class="card reveal p-5"><div class="flex items-start"><span class="icon-box size-11 rounded-full border border-amber/40 bg-primary-container text-amber"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">qr_code_scanner</span></span><span class="ml-auto text-[22px] font-bold text-zinc-muted">1</span></div><h3 class="mt-4 font-semibold">{{ __('Scan QR') }}</h3><p class="mt-1 text-body-sm text-on-surface-variant">{{ __('Pindai QR Code pada produk Anda') }}</p></div>
                        <div class="card reveal reveal-1 p-5"><div class="flex items-start"><span class="icon-box size-11 rounded-full border border-amber/40 bg-primary-container text-amber"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">receipt_long</span></span><span class="ml-auto text-[22px] font-bold text-zinc-muted">2</span></div><h3 class="mt-4 font-semibold">{{ __('Ajukan Klaim') }}</h3><p class="mt-1 text-body-sm text-on-surface-variant">{{ __('Isi formulir dan unggah bukti pembelian') }}</p></div>
                        <div class="card reveal reveal-2 p-5"><div class="flex items-start"><span class="icon-box size-11 rounded-full border border-amber/40 bg-primary-container text-amber"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">storefront</span></span><span class="ml-auto text-[22px] font-bold text-zinc-muted">3</span></div><h3 class="mt-4 font-semibold">{{ __('Bawa Barang ke Toko') }}</h3><p class="mt-1 text-body-sm text-on-surface-variant">{{ __('Antrean dimulai saat barang diterima fisik') }}</p></div>
                        <div class="card reveal reveal-3 p-5"><div class="flex items-start"><span class="icon-box size-11 rounded-full border border-amber/40 bg-primary-container text-amber"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">check_circle</span></span><span class="ml-auto text-[22px] font-bold text-zinc-muted">4</span></div><h3 class="mt-4 font-semibold">{{ __('Pantau & Ambil') }}</h3><p class="mt-1 text-body-sm text-on-surface-variant">{{ __('Lacak status sampai siap diambil') }}</p></div>
                    </div>
                </div>
            </section>

            <section id="tentang" class="scroll-mt-24 mx-auto max-w-7xl px-6 pb-16">
                <div class="card-brand-border reveal grid grid-cols-1 items-center gap-10 p-8 md:grid-cols-[auto_minmax(0,1fr)]">
                    <div class="flex flex-col items-center gap-3">
                        @php
                            $sel = '';
                            for ($y = 0; $y < 21; $y++) {
                                for ($x = 0; $x < 21; $x++) {
                                    $zonaFinder = ($x < 8 && $y < 8) || ($x > 12 && $y < 8) || ($x < 8 && $y > 12);
                                    if ($zonaFinder) {
                                        continue;
                                    }
                                    if ((($x * 31 + $y * 17 + $x * $y * 7) % 9) < 4) {
                                        $sel .= '<rect x="'.$x.'" y="'.$y.'" width="1" height="1"/>';
                                    }
                                }
                            }
                            $finder = fn ($fx, $fy) => '<rect x="'.$fx.'" y="'.$fy.'" width="7" height="7"/><rect x="'.($fx + 1).'" y="'.($fy + 1).'" width="5" height="5" fill="#fff"/><rect x="'.($fx + 2).'" y="'.($fy + 2).'" width="3" height="3"/>';
                        @endphp
                        <div class="w-52.5 overflow-hidden rounded-2xl bg-white p-3" role="img" aria-label="{{ __('Ilustrasi pola QR Code') }}">
                            <svg viewBox="0 0 21 21" class="h-auto w-full" fill="#111" aria-hidden="true">{!! $sel !!}{!! $finder(0, 0) !!}{!! $finder(14, 0) !!}{!! $finder(0, 14) !!}</svg>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber px-3.5 py-1.5 text-label-md font-semibold text-on-amber"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified_user</span>{{ __('Reed-Solomon Level H — tahan kerusakan ±30%') }}</span>
                    </div>
                    <div>
                        <h2 class="text-headline-lg font-bold">{{ __('Satu QR untuk Satu Produk') }}</h2>
                        <p class="mt-3 leading-relaxed text-on-surface-variant">{{ __('Setiap unit perkakas dari CV Asia Baut dilengkapi satu QR Code unik berketahanan tinggi. Cukup pindai label tersebut untuk memeriksa masa berlaku garansi, mengajukan klaim perbaikan dengan bukti pembelian, serta memantau riwayat dan antrean service secara langsung.') }}</p>
                        <a href="#lacak" class="btn btn-primary mt-5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">qr_code_scanner</span>{{ __('Mulai dari Scan QR') }}</a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-outline-variant">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-6 py-6">
                <span class="icon-box size-9 rounded-full bg-primary"><svg viewBox="0 0 24 24" class="size-5 text-white" fill="currentColor" aria-hidden="true"><path d="M12.7 2.3 21 6.6v10.8l-8.3 4.3-8.3-4.3V6.6L12.7 2.3Zm-.7 4.2a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 3a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z"/></svg></span>
                <div><p class="text-body-md font-semibold">{{ __('ASIA BAUT — CV Asia Baut') }}</p><p class="text-label-md text-on-surface-variant">{{ __('Sistem antrean dan pelacakan status service perkakas') }}</p></div>
                @guest
                    <a href="{{ route('login') }}" wire:navigate class="ml-auto text-body-sm text-on-surface-variant hover:text-on-surface">{{ __('Masuk') }}</a>
                @endguest
            </div>
        </footer>
    </body>
</html>
