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

        {{-- Nomor halaman: jendela geser — maksimal 7 halaman tampil semua;
             lebih dari itu tampil halaman pertama, 3 nomor mengikuti posisi
             halaman aktif, dan halaman terakhir, dipisah "..." --}}
        @php
            $lastPage = $paginator->lastPage();
            $currentPage = $paginator->currentPage();

            if ($lastPage <= 7) {
                $windowPages = range(1, $lastPage);
            } else {
                // Jendela geser 3 nomor mengikuti halaman aktif: di awal tampil
                // 1 2 3 ... terakhir; di akhir tampil 1 ... (terakhir-2) terakhir;
                // di tengah tampil 1 ... (aktif-1) aktif (aktif+1) ... terakhir.
                $start = max(1, min($currentPage - 1, $lastPage - 2));
                $windowPages = array_values(array_unique(array_merge(
                    [1],
                    [$start, $start + 1, $start + 2],
                    [$lastPage]
                )));
                sort($windowPages);
            }

            $prevWindowPage = null;
        @endphp

        @foreach ($windowPages as $page)
            @if ($prevWindowPage !== null && $page - $prevWindowPage > 1)
                <span aria-disabled="true" class="flex size-9 items-center justify-center text-on-surface-variant">...</span>
            @endif

            @if ($page == $currentPage)
                <span aria-current="page" class="flex size-9 items-center justify-center rounded-full border border-primary bg-primary text-body-sm font-semibold text-white">{{ $page }}</span>
            @else
                <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" aria-label="{{ __('Ke halaman :page', ['page' => $page]) }}" class="flex size-9 items-center justify-center rounded-full border border-outline-variant bg-surface-elevated text-body-sm font-medium text-on-surface-variant transition hover:border-primary hover:text-on-surface">{{ $page }}</button>
            @endif

            @php $prevWindowPage = $page; @endphp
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
