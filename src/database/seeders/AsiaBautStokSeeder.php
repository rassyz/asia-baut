<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Produk stok toko: QR sudah dibuat dan dapat dicetak/ditempel,
 * tetapi BELUM AKTIF karena belum dibeli customer (alur aktivasi QR).
 *
 * Semua produk ditandai kode "STK-". Hapus semuanya dengan:
 * php artisan asia-baut:bersihkan-stok
 *
 * Jalankan: php artisan db:seed --class=AsiaBautStokSeeder
 */
class AsiaBautStokSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::where('code', 'like', 'STK-%')->exists()) {
            $this->command?->warn('Produk stok STK- sudah ada — seeder stok dilewati.');

            return;
        }

        $definisi = [
            ['Kunci Pas Set 14 in 1', 'Tekiro', 12],
            ['Obeng Set Presisi 32 in 1', 'Nankai', 6],
            ['Tang Kombinasi 8 Inch', 'Tekiro', 12],
            ['Palu Karet 16oz', 'Wipro', 6],
            ['Mesin Amplas Orbital 125mm', 'Ryu', 12],
            ['Kompresor Angin Mini 12V', 'Krisbow', 12],
            ['Kunci Ring Set 12 Pcs', 'Tekiro', 24],
            ['Bor Baterai 20V Brushless', 'DCA', 24],
        ];

        foreach ($definisi as $i => [$name, $brand, $warrantyMonths]) {
            Product::create([
                'code' => 'STK-' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'name' => $name,
                'brand' => $brand,
                // Belum dibeli: tanggal pembelian kosong, QR nonaktif.
                // qr_token dibuat otomatis oleh model.
                'purchase_date' => null,
                'warranty_months' => $warrantyMonths,
                'qr_correction_level' => 'H',
                'is_active' => false,
                'activated_at' => null,
            ]);
        }

        $this->command?->info('Seeder stok selesai: ' . count($definisi) . ' produk STK- berstatus QR belum aktif.');
    }
}
