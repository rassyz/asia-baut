<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceClaim;
use App\Models\ServiceStatusHistory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BersihkanDemo extends Command
{
    protected $signature = 'asia-baut:bersihkan-demo';

    protected $description = 'Hapus semua data demo resmi Asia Baut (produk DEMO-, customer 0813000)';

    public function handle(): int
    {
        $productIds = Product::where('code', 'like', 'DEMO-%')->pluck('id');

        if ($productIds->isEmpty()) {
            $this->info('Tidak ada data demo resmi.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($productIds) {
            $serviceIds = Service::whereIn('product_id', $productIds)->pluck('id');

            ServiceStatusHistory::whereIn('service_id', $serviceIds)->delete();
            Service::whereIn('id', $serviceIds)->delete();
            ServiceClaim::whereIn('product_id', $productIds)->delete();
            Product::whereIn('id', $productIds)->delete();
            Customer::where('phone', 'like', '0813000%')->delete();
        });

        $this->info('Data demo resmi dibersihkan: '.$productIds->count().' produk beserta klaim, service, dan riwayatnya.');

        return self::SUCCESS;
    }
}
