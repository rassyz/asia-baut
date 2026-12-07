<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-100 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-50">
        <header class="bg-zinc-900 text-white">
            <div class="mx-auto flex max-w-3xl items-center gap-3 px-4 py-4">
                <div class="flex size-10 items-center justify-center rounded-md bg-brand font-bold text-white">
                    {{ strtoupper(substr(config('app.name'), 0, 1)) }}
                </div>
                <div>
                    <p class="leading-tight font-bold">{{ config('app.name') }}</p>
                    <p class="text-xs leading-tight text-zinc-400">{{ __('Service Perkakas & Penjualan Teknik') }}</p>
                </div>
                <div class="ml-auto">
                    @auth
                        <flux:button :href="route('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:button>
                    @else
                        <flux:button :href="route('login')" wire:navigate>{{ __('Masuk') }}</flux:button>
                    @endauth
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-3xl px-4 py-10">
            <h1 class="text-3xl font-bold tracking-tight">{{ __('Lacak Status Service Perkakas Anda') }}</h1>
            <p class="mt-3 max-w-xl text-zinc-600 dark:text-zinc-400">
                {{ __('Setiap produk bergaransi di CV. Asia Baut memiliki label QR. Scan label pada produk Anda untuk melihat info garansi, mengajukan klaim, dan memantau antrean service — tanpa perlu membuat akun.') }}
            </p>

            <ol class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach ([
                    ['1', __('Scan QR Produk'), __('Arahkan kamera ke label QR pada produk untuk membuka halaman produk Anda.')],
                    ['2', __('Ajukan Klaim'), __('Isi formulir klaim dan unggah bukti pembelian bila produk bermasalah dalam masa garansi.')],
                    ['3', __('Pantau Antrean'), __('Setelah barang diterima di toko, nomor antrean dan status pengerjaan tampil di halaman yang sama.')],
                    ['4', __('Ambil Barang'), __('Status berubah menjadi Selesai — barang siap diambil di toko atau dikirim via ekspedisi.')],
                ] as [$no, $title, $desc])
                    <li class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                        <div class="flex size-8 items-center justify-center rounded-full bg-brand text-sm font-bold text-white">{{ $no }}</div>
                        <p class="mt-3 font-semibold">{{ $title }}</p>
                        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">{{ $desc }}</p>
                    </li>
                @endforeach
            </ol>

            <p class="mt-8 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                {{ __('Tidak bisa scan? Minta bantuan petugas toko — nomor kode produk pada label dapat dipakai untuk memeriksa status service Anda.') }}
            </p>
        </main>

        <footer class="mx-auto max-w-3xl px-4 pb-8 text-center text-xs text-zinc-500 dark:text-zinc-400">
            {{ config('app.name') }} &middot; {{ __('Sistem Antrean & Pelacakan Status Service') }}
        </footer>

        @fluxScripts
    </body>
</html>
