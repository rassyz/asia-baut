<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceClaim;
use App\Models\ServiceStatusHistory;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BersihkanDummy extends Command
{
    protected $signature = 'asia-baut:bersihkan-dummy';

    protected $description = 'Hapus semua data dummy Asia Baut (produk DMY-, customer 0899, teknisi dummy)';

    public function handle(): int
    {
        $productIds = Product::where('code', 'like', 'DMY-%')->pluck('id');

        if ($productIds->isEmpty()) {
            $this->info('Tidak ada data dummy.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($productIds) {
            $serviceIds = Service::whereIn('product_id', $productIds)->pluck('id');

            ServiceStatusHistory::whereIn('service_id', $serviceIds)->delete();
            Service::whereIn('id', $serviceIds)->delete();
            ServiceClaim::whereIn('product_id', $productIds)->delete();
            Product::whereIn('id', $productIds)->delete();
            Customer::where('phone', 'like', '0899%')->delete();
            User::whereIn('email', ['teknisi2@asiabaut.test', 'teknisi3@asiabaut.test'])->delete();
        });

        $this->info('Data dummy dibersihkan: ' . $productIds->count() . ' produk beserta klaim, service, dan riwayatnya.');

        return self::SUCCESS;
    }
}
