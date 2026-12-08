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
 * Data demo RESMI untuk presentasi & dokumentasi (Bab 4 / sidang).
 *
 * Berbeda dari AsiaBautDemoSeeder (data dummy volume besar untuk uji
 * pagination): dataset ini kecil, realistis, dan bercerita — sekali seed,
 * semua layar utama langsung mempunyai contoh nyata untuk didemokan.
 *
 * Semua data ditandai: kode produk "DEMO-", nomor HP customer "0813000".
 * Hapus semuanya dengan: php artisan asia-baut:bersihkan-demo
 *
 * Jalankan: php artisan db:seed --class=AsiaBautDemoResmiSeeder
 */
class AsiaBautDemoResmiSeeder extends Seeder
{
    private User $admin;

    private User $teknisi;

    /** @var array<string, int> nomor antrean terakhir per tanggal (Y-m-d) */
    private array $nomorPerTanggal = [];

    public function run(): void
    {
        $admin = User::where('role', UserRole::Admin)->first();
        $teknisi = User::where('email', 'teknisi@asiabaut.test')->first();

        if ($admin === null || $teknisi === null) {
            $this->command->error('Akun admin/teknisi demo belum ada. Jalankan dulu: php artisan db:seed');

            return;
        }

        if (Product::where('code', 'like', 'DEMO-%')->exists()) {
            $this->command->warn('Data demo resmi sudah ada. Bersihkan dulu dengan: php artisan asia-baut:bersihkan-demo');

            return;
        }

        $this->admin = $admin;
        $this->teknisi = $teknisi;

        $customers = $this->buatCustomers();
        $p = $this->buatProducts();

        // --- Antrean hari ini (nomor mengikuti urutan penerimaan fisik) -------
        // DEMO-004: selesai hari ini, siap diambil (antrean 1).
        $claim = $this->buatKlaim($p[3], $customers[3], ClaimStatus::Disetujui, now()->subDays(2), 'Hasil potongan miring dan tidak presisi seperti sebelumnya.');
        $service = $this->buatServiceDiterima($claim, today()->setTime(7, 50));
        $this->catat($service, null, ServiceStatus::Waiting, $this->admin, today()->setTime(7, 50));
        $this->catat($service, ServiceStatus::Waiting, ServiceStatus::Progress, $this->teknisi, today()->setTime(8, 10));
        $this->catat($service, ServiceStatus::Progress, ServiceStatus::Done, $this->teknisi, today()->setTime(10, 15));
        $service->update(['technician_id' => $this->teknisi->id, 'status' => ServiceStatus::Done, 'completed_at' => today()->setTime(10, 15)]);

        // DEMO-001: sedang dikerjakan teknisi (antrean 2).
        $claim = $this->buatKlaim($p[0], $customers[0], ClaimStatus::Disetujui, now()->subDay(), 'Mesin bor tidak mau menyala sama sekali sejak kemarin pagi.');
        $service = $this->buatServiceDiterima($claim, today()->setTime(8, 5));
        $this->catat($service, null, ServiceStatus::Waiting, $this->admin, today()->setTime(8, 5));
        $this->catat($service, ServiceStatus::Waiting, ServiceStatus::Progress, $this->teknisi, today()->setTime(8, 40));
        $service->update(['technician_id' => $this->teknisi->id, 'status' => ServiceStatus::Progress]);

        // DEMO-002: ditahan, menunggu sparepart (antrean 3).
        $claim = $this->buatKlaim($p[1], $customers[1], ClaimStatus::Disetujui, now()->subDay(), 'Gerinda bergetar kuat dan muncul percikan dari bagian karbon.');
        $service = $this->buatServiceDiterima($claim, today()->setTime(8, 20));
        $this->catat($service, null, ServiceStatus::Waiting, $this->admin, today()->setTime(8, 20));
        $this->catat($service, ServiceStatus::Waiting, ServiceStatus::Progress, $this->teknisi, today()->setTime(9, 0));
        $this->catat($service, ServiceStatus::Progress, ServiceStatus::OnHold, $this->teknisi, today()->setTime(9, 35), 'Menunggu sparepart karbon brush dari distributor.');
        $service->update(['technician_id' => $this->teknisi->id, 'status' => ServiceStatus::OnHold]);

        // DEMO-003: menunggu giliran dalam antrean (antrean 4).
        $claim = $this->buatKlaim($p[2], $customers[2], ClaimStatus::Disetujui, now()->subDay(), 'Mesin las sering mati sendiri saat dipakai lebih dari sepuluh menit.');
        $service = $this->buatServiceDiterima($claim, today()->setTime(8, 45));
        $this->catat($service, null, ServiceStatus::Waiting, $this->admin, today()->setTime(8, 45));

        // --- Klaim & penerimaan ----------------------------------------------
        // DEMO-005 & DEMO-013: klaim menunggu validasi Admin.
        $this->buatKlaim($p[4], $customers[4], ClaimStatus::Menunggu, now()->subHours(5), 'Kompresor tidak mau mengisi angin, tekanan selalu kosong.');
        $this->buatKlaim($p[12], $customers[5], ClaimStatus::Menunggu, now()->subHours(2), 'Sabuk amplas cepat lepas dan hasil amplasan tidak rata.');

        // DEMO-006: klaim disetujui, barang belum diterima fisik (Menunggu Penerimaan).
        $claim = $this->buatKlaim($p[5], $customers[5], ClaimStatus::Disetujui, now()->subDay(), 'Impact wrench tenaganya melemah dan bunyi kasar saat dipakai.');
        Service::create([
            'service_claim_id' => $claim->id,
            'product_id' => $p[5]->id,
            'customer_id' => $claim->customer_id,
            'status' => ServiceStatus::Waiting,
        ]);

        // DEMO-007: klaim ditolak dengan alasan.
        $this->buatKlaim($p[6], $customers[6], ClaimStatus::Ditolak, now()->subDays(5), 'Mesin poles tidak berputar setelah saya bongkar sendiri di rumah.');

        // --- Riwayat selesai ---------------------------------------------------
        // DEMO-008: selesai 3 hari lalu, sudah diambil di toko.
        $diterima = today()->subDays(3)->setTime(9, 10);
        $claim = $this->buatKlaim($p[7], $customers[7], ClaimStatus::Disetujui, $diterima->copy()->subDay(), 'Bor obeng tidak bisa mengisi daya, lampu indikator tidak menyala.');
        $service = $this->buatServiceDiterima($claim, $diterima);
        $this->catat($service, null, ServiceStatus::Waiting, $this->admin, $diterima);
        $this->catat($service, ServiceStatus::Waiting, ServiceStatus::Progress, $this->teknisi, $diterima->copy()->addMinutes(30));
        $selesai = $diterima->copy()->addHours(4);
        $this->catat($service, ServiceStatus::Progress, ServiceStatus::Done, $this->teknisi, $selesai);
        $this->catat($service, ServiceStatus::Done, ServiceStatus::Picked, $this->admin, $selesai->copy()->addDay());
        $service->update([
            'technician_id' => $this->teknisi->id,
            'status' => ServiceStatus::Picked,
            'completed_at' => $selesai,
            'pickup_method' => 'toko',
            'picked_at' => $selesai->copy()->addDay(),
        ]);

        // DEMO-009: selesai kemarin, dikirim via ekspedisi.
        $diterima = today()->subDay()->setTime(9, 30);
        $claim = $this->buatKlaim($p[8], $customers[0], ClaimStatus::Disetujui, $diterima->copy()->subDay(), 'Heat gun hanya mengeluarkan angin dingin, elemen pemanas tidak bekerja.');
        $service = $this->buatServiceDiterima($claim, $diterima);
        $this->catat($service, null, ServiceStatus::Waiting, $this->admin, $diterima);
        $this->catat($service, ServiceStatus::Waiting, ServiceStatus::Progress, $this->teknisi, $diterima->copy()->addMinutes(25));
        $selesai = $diterima->copy()->addHours(3);
        $this->catat($service, ServiceStatus::Progress, ServiceStatus::Done, $this->teknisi, $selesai);
        $this->catat($service, ServiceStatus::Done, ServiceStatus::Picked, $this->admin, $selesai->copy()->addHours(2));
        $service->update([
            'technician_id' => $this->teknisi->id,
            'status' => ServiceStatus::Picked,
            'completed_at' => $selesai,
            'pickup_method' => 'ekspedisi',
            'picked_at' => $selesai->copy()->addHours(2),
        ]);

        // DEMO-010 (garansi habis) serta DEMO-011 & DEMO-012 (stok belum aktif)
        // sengaja tanpa klaim: halaman publiknya menampilkan pemberitahuan
        // garansi habis / QR belum diaktifkan.

        $this->command->info('Data demo resmi selesai: 13 produk, 8 customer, 10 klaim, 7 service.');
    }

    /** @return array<int, Customer> */
    private function buatCustomers(): array
    {
        $nama = [
            'Budi Santoso', 'Agus Wijaya', 'Slamet Riyadi', 'Joko Prasetyo',
            'Bambang Sutrisno', 'Rudi Hartono', 'Eko Purnomo', 'Andi Kurniawan',
        ];
        $alamat = [
            'Jl. Merdeka No. 12, Tangerang', 'Jl. Sudirman No. 45, Jakarta Barat',
            'Jl. Gajah Mada No. 8, Tangerang', 'Jl. Raya Serpong No. 21, Tangerang Selatan',
            'Jl. Ciledug Raya No. 3, Tangerang', 'Jl. KH Hasyim Ashari No. 17, Tangerang',
            'Jl. Daan Mogot No. 30, Jakarta Barat', 'Jl. Imam Bonjol No. 9, Tangerang',
        ];

        $customers = [];
        foreach ($nama as $i => $name) {
            $customers[] = Customer::create([
                'name' => $name,
                'phone' => '0813000'.str_pad((string) ($i + 1), 5, '0', STR_PAD_LEFT),
                'email' => 'demo'.($i + 1).'@example.test',
                'address' => $alamat[$i],
            ]);
        }

        return $customers;
    }

    /** @return array<int, Product> */
    private function buatProducts(): array
    {
        // [nama, merek, bulan sejak pembelian (null = stok belum aktif), masa garansi]
        $definisi = [
            ['Mesin Bor 13mm', 'Bosch', 3, 12],
            ['Gerinda Tangan 4 Inch', 'Makita', 5, 12],
            ['Mesin Las 450 Watt', 'Tekken', 2, 24],
            ['Circular Saw 7 Inch', 'Ryu', 7, 12],
            ['Kompresor Mini 1 HP', 'NRT-Pro', 4, 6],
            ['Impact Wrench 1/2 Inch', 'Tekiro', 6, 12],
            ['Mesin Poles Mobil', 'Wipro', 8, 12],
            ['Bor Obeng Elektrik 12V', 'Tekken', 10, 24],
            ['Heat Gun 2000 Watt', 'Ryu', 5, 12],
            ['Mesin Serut Kayu', 'Tekiro', 30, 12], // garansi sudah habis
            ['Kunci Pas Set 14 in 1', 'Tekiro', null, 12], // stok, QR belum aktif
            ['Obeng Set Presisi 32 in 1', 'Lippro', null, 12], // stok, QR belum aktif
            ['Mesin Amplas Belt', 'Makita', 3, 12],
        ];

        $products = [];
        foreach ($definisi as $i => [$name, $brand, $bulanLalu, $garansi]) {
            $products[] = Product::create([
                'code' => 'DEMO-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'name' => $name,
                'brand' => $brand,
                'purchase_date' => $bulanLalu === null ? null : now()->subMonths($bulanLalu)->subDays($i % 10),
                'is_active' => $bulanLalu !== null,
                'activated_at' => $bulanLalu === null ? null : now()->subMonths($bulanLalu)->subDays($i % 10),
                'warranty_months' => $garansi,
                'qr_token' => Str::random(48),
                'qr_correction_level' => 'H',
            ]);
        }

        return $products;
    }

    private function buatKlaim(Product $product, Customer $customer, ClaimStatus $status, CarbonInterface $dibuat, string $keluhan): ServiceClaim
    {
        $claim = ServiceClaim::create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'issue_description' => $keluhan,
            'order_id' => 'INV-DEMO-'.$product->code,
            'purchase_proof_path' => 'klaim/bukti/demo-nota.jpg',
            'status' => $status,
            'rejection_reason' => $status === ClaimStatus::Ditolak
                ? 'Kerusakan disebabkan pembongkaran di luar bengkel resmi, di luar ketentuan garansi.'
                : null,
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

    private function catat(Service $service, ?ServiceStatus $dari, ServiceStatus $ke, User $oleh, CarbonInterface $waktu, ?string $catatan = null): void
    {
        $history = ServiceStatusHistory::create([
            'service_id' => $service->id,
            'from_status' => $dari,
            'to_status' => $ke,
            'changed_by' => $oleh->id,
            'notes' => $catatan,
        ]);
        $history->forceFill(['created_at' => $waktu, 'updated_at' => $waktu])->saveQuietly();
    }
}
