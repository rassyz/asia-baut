<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class BersihkanStok extends Command
{
    protected $signature = 'asia-baut:bersihkan-stok';

    protected $description = 'Hapus semua produk stok Asia Baut (kode STK-) hasil AsiaBautStokSeeder';

    public function handle(): int
    {
        $count = Product::where('code', 'like', 'STK-%')->count();

        if ($count === 0) {
            $this->info('Tidak ada produk stok STK-.');

            return self::SUCCESS;
        }

        // Produk stok belum punya klaim/service, jadi cukup hapus produknya.
        Product::where('code', 'like', 'STK-%')->delete();

        $this->info('Produk stok dibersihkan: ' . $count . ' produk.');

        return self::SUCCESS;
    }
}
