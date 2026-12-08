<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Appearance settings')] class extends Component {
    //
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Appearance settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Appearance')" :subheading="__('Update the appearance settings for your account')">
        <p class="mb-4 max-w-md text-sm text-zinc-600 dark:text-zinc-400">
            {{ __('Tema tampilan aplikasi Asia Baut. Pilihan "Sistem" mengikuti mode terang/gelap perangkat Anda; tombol Appearance di bilah atas tetap cara tercepat berganti tema.') }}
        </p>

        <div class="flex max-w-md gap-1 rounded-full border border-outline-variant bg-surface-elevated p-1" role="group" aria-label="{{ __('Tema tampilan') }}">
            <button type="button" data-theme-choice="light" class="theme-choice flex flex-1 items-center justify-center gap-2 rounded-full px-4 py-2 text-sm font-semibold text-on-surface-variant transition">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">light_mode</span>{{ __('Terang') }}
            </button>
            <button type="button" data-theme-choice="dark" class="theme-choice flex flex-1 items-center justify-center gap-2 rounded-full px-4 py-2 text-sm font-semibold text-on-surface-variant transition">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dark_mode</span>{{ __('Gelap') }}
            </button>
            <button type="button" data-theme-choice="system" class="theme-choice flex flex-1 items-center justify-center gap-2 rounded-full px-4 py-2 text-sm font-semibold text-on-surface-variant transition">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">computer</span>{{ __('Sistem') }}
            </button>
        </div>

        <script>
            (function () {
                var KEY = 'asiabaut-theme';
                var buttons = document.querySelectorAll('.theme-choice');

                function effective(choice) {
                    if (choice === 'light' || choice === 'dark') return choice;
                    if (choice === 'system') return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
                    return 'dark';
                }

                function paint() {
                    var current = 'dark';
                    try { current = localStorage.getItem(KEY) || 'dark'; } catch (e) {}
                    buttons.forEach(function (b) {
                        var active = b.dataset.themeChoice === current;
                        b.style.background = active ? 'var(--color-primary)' : 'transparent';
                        b.style.color = active ? '#fff' : '';
                        b.setAttribute('aria-pressed', active ? 'true' : 'false');
                    });
                }

                buttons.forEach(function (b) {
                    b.addEventListener('click', function () {
                        var choice = b.dataset.themeChoice;
                        try { localStorage.setItem(KEY, choice); } catch (e) {}
                        var d = effective(choice);
                        document.documentElement.dataset.theme = d;
                        document.documentElement.classList.toggle('dark', d === 'dark');
                        paint();
                    });
                });

                paint();
            })();
        </script>
    </x-pages::settings.layout>
</section>
