<x-layouts::app :title="__('Pratinjau Desain')">
    <div class="flex w-full flex-1 flex-col gap-6">
        <div>
            <flux:heading size="xl">{{ __('Pratinjau Sistem Desain') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Halaman sementara Fase 2.4 untuk validasi visual Workshop Industrial. Dihapus setelah validasi selesai.') }}</flux:text>
        </div>

        <x-card title="Tipografi & Kode">
            <div class="flex flex-col gap-2">
                <flux:heading size="lg">{{ __('Heading — Antrean Service Hari Ini') }}</flux:heading>
                <flux:text>{{ __('Body — Barang diterima di toko, masuk antrean berdasarkan waktu penerimaan fisik.') }}</flux:text>
                <flux:text class="text-xs">{{ __('Caption — Diperbarui terakhir 09.41 WIB') }}</flux:text>
                <p class="font-mono text-sm">{{ __('Kode produk:') }} <span class="font-medium">TL-WRN-0001</span></p>
            </div>
        </x-card>

        <x-card title="Tombol">
            <div class="flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-3">
                    <flux:button variant="primary">{{ __('Tombol Utama Flux') }}</flux:button>
                    <flux:button>{{ __('Tombol Biasa Flux') }}</flux:button>
                    <flux:button variant="primary" disabled>{{ __('Utama Nonaktif') }}</flux:button>
                </div>
                <x-technician-button>{{ __('Mulai Kerjakan') }}</x-technician-button>
                <x-technician-button variant="secondary">{{ __('Tahan Dulu') }}</x-technician-button>
                <x-technician-button variant="danger">{{ __('Tandai Bermasalah') }}</x-technician-button>
                <x-technician-button disabled>{{ __('Selesai (Nonaktif)') }}</x-technician-button>
            </div>
        </x-card>

        <x-card title="Badge Status">
            <div class="flex flex-col gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status="\App\Enums\ServiceStatus::Waiting" />
                    <x-status-badge :status="\App\Enums\ServiceStatus::Progress" />
                    <x-status-badge :status="\App\Enums\ServiceStatus::OnHold" />
                    <x-status-badge :status="\App\Enums\ServiceStatus::Done" />
                    <x-status-badge :status="\App\Enums\ServiceStatus::Picked" />
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status="\App\Enums\ClaimStatus::Menunggu" />
                    <x-status-badge :status="\App\Enums\ClaimStatus::Disetujui" />
                    <x-status-badge :status="\App\Enums\ClaimStatus::Ditolak" />
                </div>
            </div>
        </x-card>

        <div class="grid gap-6 md:grid-cols-2">
            <x-card title="Nomor Antrean">
                <x-queue-number :number="7" />
            </x-card>

            <x-card title="Umpan Balik">
                <div class="flex flex-col gap-3">
                    <p class="rounded-md bg-red-50 px-3 py-2 text-sm font-medium text-red-700 dark:bg-red-950 dark:text-red-300">{{ __('Contoh pesan error: bukti pembelian wajib diunggah.') }}</p>
                    <p class="rounded-md bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950 dark:text-green-300">{{ __('Contoh pesan sukses: klaim berhasil dikirim.') }}</p>
                </div>
            </x-card>
        </div>

        <x-card title="State Kosong">
            <x-empty-state
                icon="inbox"
                title="Antrean kosong"
                description="Belum ada barang yang diterima hari ini. Barang yang diterima akan muncul di sini urut waktu penerimaan."
            >
                <flux:button variant="primary">{{ __('Contoh Aksi') }}</flux:button>
            </x-empty-state>
        </x-card>

        <x-card title="Formulir">
            <div class="flex max-w-md flex-col gap-4">
                <flux:input label="Nama produk" placeholder="Mis. Bor Listrik 13mm" />
                <flux:input label="Kode produk" placeholder="TL-WRN-0001" disabled />
                <flux:text class="text-xs">{{ __('Field nonaktif di atas contoh state disabled. Fokus keyboard (Tab) harus memunculkan ring oranye pada field yang aktif.') }}</flux:text>
            </div>
        </x-card>
    </div>
</x-layouts::app>
