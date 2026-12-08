@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Navigasi halaman') }}" class="flex flex-wrap items-center justify-center gap-1.5">
        {{-- Tombol sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="{{ __('Halaman sebelumnya') }}" class="flex size-9 items-center justify-center rounded-full border border-outline-variant bg-surface-elevated text-on-surface-variant opacity-40">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
            </span>
        @else
            <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled" rel="prev" aria-label="{{ __('Halaman sebelumnya') }}" class="flex size-9 items-center justify-center rounded-full border border-outline-variant bg-surface-elevated text-on-surface-variant transition hover:border-primary hover:text-on-surface">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
            </button>
        @endif

        {{-- Nomor halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span aria-disabled="true" class="flex size-9 items-center justify-center text-on-surface-variant">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="flex size-9 items-center justify-center rounded-full border border-primary bg-primary text-body-sm font-semibold text-white">{{ $page }}</span>
                    @else
                        <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" aria-label="{{ __('Ke halaman :page', ['page' => $page]) }}" class="flex size-9 items-center justify-center rounded-full border border-outline-variant bg-surface-elevated text-body-sm font-medium text-on-surface-variant transition hover:border-primary hover:text-on-surface">{{ $page }}</button>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol berikutnya --}}
        @if ($paginator->hasMorePages())
            <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled" rel="next" aria-label="{{ __('Halaman berikutnya') }}" class="flex size-9 items-center justify-center rounded-full border border-outline-variant bg-surface-elevated text-on-surface-variant transition hover:border-primary hover:text-on-surface">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
            </button>
        @else
            <span aria-disabled="true" aria-label="{{ __('Halaman berikutnya') }}" class="flex size-9 items-center justify-center rounded-full border border-outline-variant bg-surface-elevated text-on-surface-variant opacity-40">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
            </span>
        @endif
    </nav>
@endif
