<?php

namespace Tests\Feature\AsiaBaut;

use App\Enums\ClaimStatus;
use App\Enums\ServiceStatus;
use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceClaim;
use App\Models\User;
use Database\Seeders\AsiaBautDemoResmiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

/**
 * Seeder demo resmi (Tahap 4.4): dataset presentasi kecil dan bercerita,
 * ditandai kode produk DEMO- dan HP customer 0813000.
 */
class DemoResmiSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([['Admin Demo', 'admin@asiabaut.test', UserRole::Admin], ['Teknisi Demo', 'teknisi@asiabaut.test', UserRole::Teknisi]] as [$name, $email, $role]) {
            $user = new User;
            $user->name = $name;
            $user->email = $email;
            $user->role = $role;
            $user->password = 'password';
            $user->email_verified_at = now();
            $user->is_active = true;
            $user->save();
        }
    }

    public function test_demo_seeder_builds_the_presentation_dataset(): void
    {
        $this->seed(AsiaBautDemoResmiSeeder::class);

        // 13 produk: 11 aktif (salah satunya garansi habis), 2 stok belum aktif.
        $this->assertSame(13, Product::where('code', 'like', 'DEMO-%')->count());
        $this->assertSame(2, Product::where('code', 'like', 'DEMO-%')->where('is_active', false)->count());

        $habis = Product::where('code', 'DEMO-010')->first();
        $this->assertNotNull($habis);
        $this->assertTrue($habis->is_active);
        $this->assertFalse($habis->warrantyIsActive());

        $this->assertSame(8, Customer::where('phone', 'like', '0813000%')->count());

        // Klaim: 2 menunggu, 7 disetujui, 1 ditolak.
        $this->assertSame(2, ServiceClaim::whereHas('product', fn ($q) => $q->where('code', 'like', 'DEMO-%'))->where('status', ClaimStatus::Menunggu)->count());
        $this->assertSame(7, ServiceClaim::whereHas('product', fn ($q) => $q->where('code', 'like', 'DEMO-%'))->where('status', ClaimStatus::Disetujui)->count());
        $this->assertSame(1, ServiceClaim::whereHas('product', fn ($q) => $q->where('code', 'like', 'DEMO-%'))->where('status', ClaimStatus::Ditolak)->count());

        // Service: antrean hari ini berisi semua status berjalan + riwayat diambil.
        $services = Service::whereHas('product', fn ($q) => $q->where('code', 'like', 'DEMO-%'))->get();
        $this->assertSame(7, $services->count());
        $this->assertSame(1, $services->where('status', ServiceStatus::Progress)->count());
        $this->assertSame(1, $services->where('status', ServiceStatus::OnHold)->count());
        $this->assertSame(1, $services->where('status', ServiceStatus::Done)->count());
        $this->assertSame(2, $services->where('status', ServiceStatus::Picked)->count());

        // Satu service disetujui tetapi belum diterima fisik (tanpa nomor antrean),
        // dan nomor antrean hari ini berurutan 1-4.
        $belumDiterima = $services->whereNull('received_at');
        $this->assertSame(1, $belumDiterima->count());
        $hariIni = $services->filter(fn ($s) => $s->received_at && $s->received_at->isToday())
            ->pluck('queue_number')->sort()->values()->all();
        $this->assertSame([1, 2, 3, 4], $hariIni);
    }

    public function test_demo_seeder_refuses_to_run_twice(): void
    {
        $this->seed(AsiaBautDemoResmiSeeder::class);
        $this->seed(AsiaBautDemoResmiSeeder::class);

        $this->assertSame(13, Product::where('code', 'like', 'DEMO-%')->count());
    }

    public function test_cleanup_removes_only_demo_data(): void
    {
        $this->seed(AsiaBautDemoResmiSeeder::class);

        $lain = new Product;
        $lain->code = 'ASLI-001';
        $lain->name = 'Produk Asli';
        $lain->purchase_date = now();
        $lain->warranty_months = 12;
        $lain->is_active = true;
        $lain->activated_at = now();
        $lain->save();

        Artisan::call('asia-baut:bersihkan-demo');

        $this->assertSame(0, Product::where('code', 'like', 'DEMO-%')->count());
        $this->assertSame(0, Customer::where('phone', 'like', '0813000%')->count());
        $this->assertDatabaseHas('products', ['code' => 'ASLI-001']);
    }
}
