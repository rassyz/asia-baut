<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-100 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-50">
        <header class="bg-zinc-900 text-white dark:bg-zinc-900">
            <div class="mx-auto flex max-w-md items-center gap-3 px-4 py-4">
                <div class="flex size-10 items-center justify-center rounded-md bg-brand font-bold text-white">
                    {{ strtoupper(substr(config('app.name'), 0, 1)) }}
                </div>
                <div>
                    <p class="leading-tight font-bold">{{ config('app.name') }}</p>
                    <p class="text-xs leading-tight text-zinc-400">{{ __('Info Produk & Status Service') }}</p>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-md px-4 py-6">
            {{ $slot }}
        </main>

        <footer class="mx-auto max-w-md px-4 pb-8 text-center text-xs text-zinc-500 dark:text-zinc-400">
            {{ __('Tunjukkan halaman ini atau label QR produk Anda saat datang ke toko.') }}
        </footer>

        @fluxScripts
    </body>
</html>
