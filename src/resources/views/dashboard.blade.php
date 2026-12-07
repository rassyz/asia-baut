<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4">
        <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
            <flux:heading size="xl">{{ __('Selamat datang, :name', ['name' => auth()->user()->name]) }}</flux:heading>

            <div class="mt-2 flex items-center gap-2">
                <flux:text>{{ __('Anda masuk sebagai') }}</flux:text>
                <flux:badge>{{ auth()->user()->role->label() }}</flux:badge>
            </div>

            @if (auth()->user()->isAdmin())
                <flux:text class="mt-4">
                    {{ __('Dari area admin Anda mengelola produk & QR, memvalidasi klaim garansi, mengonfirmasi penerimaan barang ke antrean, dan menyelesaikan pengambilan. Halaman-halaman modulnya dibangun bertahap di Tahap 3.') }}
                </flux:text>
            @endif

            @if (auth()->user()->isTeknisi())
                <flux:text class="mt-4">
                    {{ __('Dari area teknisi Anda melihat antrean pengerjaan dan memperbarui status service: mulai, tahan, selesai. Halaman antreannya dibangun di Tahap 3.') }}
                </flux:text>
            @endif
        </div>
    </div>
</x-layouts::app>
