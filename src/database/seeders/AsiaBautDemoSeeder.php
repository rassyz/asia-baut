<?php

namespace Database\Seeders;

use App\Enums\ClaimStatus;
use App\Enums\ServiceStatus;
use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceClaim;
use App\Models\ServiceStatusHistory;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data dummy untuk pengujian pagination & tampilan.
 *
 * Semua data ditandai: kode produk "DMY-", nomor HP customer "0899",
 * teknisi tambahan teknisi2/teknisi3@asiabaut.test. Hapus semuanya
 * dengan: php artisan asia-baut:bersihkan-dummy
 *
 * Jalankan: php artisan db:seed --class=AsiaBautDemoSeeder
 */
class AsiaBautDemoSeeder extends Seeder
{
    private User $admin;

    /** @var array<int, User> */
    private array $teknisi;

    /** @var array<string, int> nomor antrean terakhir per tanggal (Y-m-d) */
    private array $nomorPerTanggal = [];

    private int $indeksKeluhan = 0;

    public function run(): void
    {
        $admin = User::where('role', UserRole::Admin)->first();
        $teknisiUtama = User::where('email', 'teknisi@asiabaut.test')->first();

        if ($admin === null || $teknisiUtama === null) {
            $this->command->error('Akun admin/teknisi demo belum ada. Jalankan dulu: php artisan db:seed');

            return;
        }

        if (Product::where('code', 'like', 'DMY-%')->exists()) {
            $this->command->warn('Data dummy sudah ada. Bersihkan dulu dengan: php artisan asia-baut:bersihkan-dummy');

            return;
        }

        $this->admin = $admin;
        $this->teknisi = [
            $teknisiUtama,
            User::updateOrCreate(['email' => 'teknisi2@asiabaut.test'], ['name' => 'Teknisi Dummy Dua', 'password' => 'password', 'role' => UserRole::Teknisi]),
            User::updateOrCreate(['email' => 'teknisi3@asiabaut.test'], ['name' => 'Teknisi Dummy Tiga', 'password' => 'password', 'role' => UserRole::Teknisi]),
        ];

        $customers = $this->buatCustomers();
        $products = $this->buatProducts();

        // A. 12 klaim menunggu validasi (produk indeks 0-11)
        for ($i = 0; $i < 12; $i++) {
            $this->buatKlaim($products[$i], $customers[$i % 15], ClaimStatus::Menunggu, now()->subDays($i % 5)->subHours($i));
        }

        // B. 5 klaim ditolak (produk indeks 12-16)
        for ($i = 12; $i < 17; $i++) {
            $this->buatKlaim($products[$i], $customers[$i % 15], ClaimStatus::Ditolak, now()->subDays(3 + ($i % 4))->subHours($i));
        }

        // C. 5 service menunggu penerimaan barang (produk indeks 17-21)
        for ($i = 17; $i < 22; $i++) {
            $claim = $this->buatKlaim($products[$i], $customers[$i % 15], ClaimStatus::Disetujui, now()->subDays(1 + ($i % 2))->subHours($i));
            Service::create([
                'service_claim_id' => $claim->id,
                'product_id' => $products[$i]->id,
                'customer_id' => $claim->customer_id,
                'status' => ServiceStatus::Waiting,
            ]);
        }

        // D+E. Service diterima HARI INI: 4 selesai menunggu diambil (nomor 1-4),
        // lalu 16 aktif (nomor 5-20): 11 menunggu, 3 dikerjakan, 2 ditahan.
        for ($i = 38; $i < 42; $i++) {
            $diterima = today()->setTime(7, ($i - 38) * 10);
            $claim = $this->buatKlaim($products[$i], $customers[$i % 15], ClaimStatus::Disetujui, $diterima->copy()->subDay());
            $service = $this->buatServiceDiterima($claim, $diterima);
            $teknisi = $this->teknisi[$i % 3];
            $this->catat($service, null, ServiceStatus::Waiting, $this->admin, $diterima);
            $this->catat($service, ServiceStatus::Waiting, ServiceStatus::Progress, $teknisi, $diterima->copy()->addMinutes(20));
            $service->update([
                'technician_id' => $teknisi->id,
                'status' => ServiceStatus::Done,
                'completed_at' => $diterima->copy()->addHours(2),
            ]);
            $this->catat($service, ServiceStatus::Progress, ServiceStatus::Done, $teknisi, $diterima->copy()->addHours(2));
        }

        $statusAktif = array_merge(
            array_fill(0, 11, ServiceStatus::Waiting),
            array_fill(0, 3, ServiceStatus::Progress),
            array_fill(0, 2, ServiceStatus::OnHold),
        );
        foreach ($statusAktif as $j => $status) {
            $i = 22 + $j;
            $diterima = today()->setTime(8, 0)->addMinutes($j * 13);
            $claim = $this->buatKlaim($products[$i], $customers[$i % 15], ClaimStatus::Disetujui, $diterima->copy()->subDay());
            $service = $this->buatServiceDiterima($claim, $diterima);
            $this->catat($service, null, ServiceStatus::Waiting, $this->admin, $diterima);

            if ($status !== ServiceStatus::Waiting) {
                $teknisi = $this->teknisi[$j % 3];
                $mulai = $diterima->copy()->addMinutes(25);
                $this->catat($service, ServiceStatus::Waiting, ServiceStatus::Progress, $teknisi, $mulai);
                $service->update(['technician_id' => $teknisi->id, 'status' => ServiceStatus::Progress]);

                if ($status === ServiceStatus::OnHold) {
                    $this->catat($service, ServiceStatus::Progress, ServiceStatus::OnHold, $teknisi, $mulai->copy()->addMinutes(40));
                    $service->update(['status' => ServiceStatus::OnHold]);
                }
            }
        }

        // F. 24 riwayat lama (produk indeks 17-40): 12 selesai, 12 sudah diambil,
        // tersebar 1-20 hari lalu; nomor antrean urut per tanggal penerimaan.
        for ($k = 0; $k < 24; $k++) {
            $product = $products[17 + $k];
            $diterima = today()->subDays(1 + ($k % 20))->setTime(8 + ($k % 3), ($k * 7) % 60);
            $claim = $this->buatKlaim($product, $customers[$k % 15], ClaimStatus::Disetujui, $diterima->copy()->subDays(1));
            $service = $this->buatServiceDiterima($claim, $diterima);
            $teknisi = $this->teknisi[$k % 3];
            $selesai = $diterima->copy()->addHours(3 + ($k % 5));
            $this->catat($service, null, ServiceStatus::Waiting, $this->admin, $diterima);
            $this->catat($service, ServiceStatus::Waiting, ServiceStatus::Progress, $teknisi, $diterima->copy()->addMinutes(30));
            $this->catat($service, ServiceStatus::Progress, ServiceStatus::Done, $teknisi, $selesai);
            $service->update([
                'technician_id' => $teknisi->id,
                'status' => ServiceStatus::Done,
                'completed_at' => $selesai,
            ]);

            if ($k >= 12) {
                $diambil = $selesai->copy()->addDay();
                $metode = $k % 2 === 0 ? 'toko' : 'ekspedisi';
                $this->catat($service, ServiceStatus::Done, ServiceStatus::Picked, $this->admin, $diambil);
                $service->update([
                    'status' => ServiceStatus::Picked,
                    'pickup_method' => $metode,
                    'picked_at' => $diambil,
                ]);
            }
        }

        $this->command->info('Data dummy selesai: 42 produk, 15 customer, 66 klaim, 49 service.');
    }

    /** @return array<int, Customer> */
    private function buatCustomers(): array
    {
        $nama = [
            'Budi Santoso',
            'Agus Wijaya',
            'Slamet Riyadi',
            'Joko Prasetyo',
            'Bambang Sutrisno',
            'Rudi Hartono',
            'Eko Purnomo',
            'Andi Kurniawan',
            'Dedi Supriadi',
            'Hendra Gunawan',
            'Fajar Ramadhan',
            'Rizki Pratama',
            'Yusuf Hamdani',
            'Anton Sujarwo',
            'Beni Setiawan',
        ];

        $customers = [];
        foreach ($nama as $i => $name) {
            $customers[] = Customer::create([
                'name' => $name,
                'phone' => '0899' . str_pad((string) ($i + 1), 8, '0', STR_PAD_LEFT),
                'email' => 'dummy' . ($i + 1) . '@example.test',
                'address' => 'Jl. Dummy No. ' . ($i + 1) . ', Tangerang',
            ]);
        }

        return $customers;
    }

    /** @return array<int, Product> */
    private function buatProducts(): array
    {
        $definisi = [
            ['Mesin Bor 13mm', 'Bosch'],
            ['Gerinda Tangan 4 Inch', 'Makita'],
            ['Mesin Serut Kayu', 'Tekiro'],
            ['Circular Saw 7 Inch', 'Ryu'],
            ['Bor Beton SDS Plus', 'Bosch'],
            ['Mesin Las 450 Watt', 'Tekken'],
            ['Kompresor Mini 1 HP', 'NRT-Pro'],
            ['Mesin Poles Mobil', 'Wipro'],
            ['Gergaji Mesin 22 Inch', 'Tekiro'],
            ['Heat Gun 2000 Watt', 'Ryu'],
            ['Mesin Amplas Belt', 'Makita'],
            ['Jigsaw 65mm', 'DCA'],
            ['Impact Wrench 1/2 Inch', 'Tekiro'],
            ['Mesin Potong Keramik', 'Bosch'],
            ['Bor Obeng Elektrik 12V', 'Tekken'],
            ['Mesin Ketam Elektrik', 'NRT-Pro'],
            ['Gerinda Duduk 6 Inch', 'Wipro'],
            ['Rotary Hammer 26mm', 'Bosch'],
            ['Mesin Profil Kayu', 'Makita'],
            ['Pompa Air Celup', 'Krisbow'],
            ['Mesin Semprot Cat', 'Tekiro'],
            ['Blower Tangan Elektrik', 'Ryu'],
            ['Mesin Bor Meja 13mm', 'Tekken'],
            ['Cut Off Saw 14 Inch', 'DCA'],
            ['Mesin Mixer Cat', 'NRT-Pro'],
            ['Stapler Tembak Angin', 'Wipro'],
            ['Mesin Paku Tembak', 'Tekiro'],
            ['Set Mata Bor 19 Pcs', 'Bosch'],
            ['Kunci Ring Pas Set 14 Pcs', 'Tekiro'],
            ['Obeng Set 32 in 1', 'Lippro'],
            ['Tang Kombinasi 8 Inch', 'Tekiro'],
            ['Kunci Inggris 10 Inch', 'Wipro'],
            ['Meteran 5 Meter', 'Tekken'],
            ['Waterpass 40cm', 'Lippro'],
            ['Kunci L Set 9 Pcs', 'Tekiro'],
            ['Palu Kambing 16oz', 'NRT-Pro'],
            ['Catok Besi 4 Inch', 'Wipro'],
            ['Mesin Gerinda Lurus', 'Makita'],
            ['Mesin Cuci Motor', 'Krisbow'],
            ['Bor Magnet 35mm', 'DCA'],
            ['Mesin Bor 10mm', 'Ryu'],
            ['Gerinda Tangan 5 Inch', 'Bosch'],
        ];
        $garansi = [12, 24, 12, 6];

        $products = [];
        foreach ($definisi as $i => [$name, $brand]) {
            // Sebagian kecil produk garansinya sudah habis (indeks 3, 11, 27).
            $bulanLalu = in_array($i, [3, 11, 27], true) ? 30 : 2 + (($i * 3) % 14);
            $products[] = Product::create([
                'code' => 'DMY-' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'name' => $name,
                'brand' => $brand,
                'purchase_date' => now()->subMonths($bulanLalu)->subDays($i % 20),
                'is_active' => true,
                'activated_at' => now()->subMonths($bulanLalu)->subDays($i % 20),
                'warranty_months' => $garansi[$i % 4],
                'qr_token' => Str::random(48),
                'qr_correction_level' => 'H',
            ]);
        }

        return $products;
    }

    private function buatKlaim(Product $product, Customer $customer, ClaimStatus $status, CarbonInterface $dibuat): ServiceClaim
    {
        $keluhan = [
            'Mesin tidak mau menyala sama sekali sejak kemarin.',
            'Suara mesin kasar dan bergetar lebih dari biasanya.',
            'Tenaga mesin melemah saat dipakai memotong.',
            'Ada bunyi berdecit dari bagian dalam mesin.',
            'Mesin cepat panas lalu mati sendiri.',
            'Kabel terkelupas dan muncul percikan kecil.',
            'Putaran mesin tidak stabil, kadang tersendat.',
            'Tombol saklar kadang tidak merespons.',
            'Hasil potongan miring, tidak presisi lagi.',
            'Mesin mengeluarkan bau terbakar saat dipakai.',
        ];

        $claim = ServiceClaim::create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'issue_description' => $keluhan[$this->indeksKeluhan++ % count($keluhan)],
            'order_id' => 'INV-DMY-' . str_pad((string) $this->indeksKeluhan, 4, '0', STR_PAD_LEFT),
            'purchase_proof_path' => 'klaim/bukti/dummy.jpg',
            'status' => $status,
            'rejection_reason' => $status === ClaimStatus::Ditolak ? 'Bukti pembelian tidak terbaca / masa garansi tidak dapat diverifikasi.' : null,
            'validated_by' => $status === ClaimStatus::Menunggu ? null : $this->admin->id,
            'validated_at' => $status === ClaimStatus::Menunggu ? null : $dibuat->copy()->addHours(3),
        ]);
        $claim->forceFill(['created_at' => $dibuat, 'updated_at' => $dibuat])->saveQuietly();

        return $claim;
    }

    private function buatServiceDiterima(ServiceClaim $claim, CarbonInterface $diterima): Service
    {
        $kunci = $diterima->format('Y-m-d');
        $nomor = ($this->nomorPerTanggal[$kunci] ?? 0) + 1;
        $this->nomorPerTanggal[$kunci] = $nomor;

        $service = Service::create([
            'service_claim_id' => $claim->id,
            'product_id' => $claim->product_id,
            'customer_id' => $claim->customer_id,
            'queue_number' => $nomor,
            'received_at' => $diterima,
            'status' => ServiceStatus::Waiting,
        ]);
        $service->forceFill(['created_at' => $diterima, 'updated_at' => $diterima])->saveQuietly();

        return $service;
    }

    private function catat(Service $service, ?ServiceStatus $dari, ServiceStatus $ke, User $oleh, CarbonInterface $waktu): void
    {
        $history = ServiceStatusHistory::create([
            'service_id' => $service->id,
            'from_status' => $dari,
            'to_status' => $ke,
            'changed_by' => $oleh->id,
        ]);
        $history->forceFill(['created_at' => $waktu, 'updated_at' => $waktu])->saveQuietly();
    }
}
