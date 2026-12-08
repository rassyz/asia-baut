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
        {{ $slot }}

        @persist('toast')
            <flux:toast />
        @endpersist

        @fluxScripts
    </body>
</html>
