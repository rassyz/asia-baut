<?php

namespace Tests\Feature\AsiaBaut;

use App\Enums\ServiceStatus;
use App\Livewire\Admin\ClaimShow;
use App\Livewire\Public\ClaimForm;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceClaim;
use App\Models\User;
use App\Services\QrCodeService;
use App\Services\QueueService;
use App\Services\ServiceStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Uji black-box untuk 8 kebutuhan fungsional dokumen Bab 3.9.1.
 * Setiap method test ditandai KF-1 s.d. KF-8 sesuai daftar kebutuhan.
 */
class BlackBoxTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $teknisi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->teknisi = User::factory()->create(['role' => 'teknisi']);
    }

    private function makeProduct(array $attrs = []): Product
    {
        return Product::create(array_merge([
            'code' => 'SKU-' . fake()->unique()->numerify('####'),
            'name' => 'Bor Listrik 13mm',
            'brand' => 'Tekiro',
            'purchase_date' => now()->subMonths(2)->toDateString(),
            'is_active' => true,
            'warranty_months' => 12,
            'qr_correction_level' => 'H',
        ], $attrs));
    }

    private function makeCustomer(): Customer
    {
        return Customer::create([
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.test',
            'address' => 'Jl. Raya No. 1',
        ]);
    }

    private function makeClaim(Product $product, Customer $customer): ServiceClaim
    {
        // refresh() wajib: status 'menunggu' adalah default level database;
        // view ClaimShow membaca $claim->status->value dari instance ini.
        return ServiceClaim::create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'issue_description' => 'Bor tidak berputar sama sekali.',
            'purchase_proof_path' => 'klaim/bukti/contoh.jpg',
        ])->refresh();
    }

    private function makeApprovedService(): Service
    {
        $claim = $this->makeClaim($this->makeProduct(), $this->makeCustomer());
        $claim->update(['status' => 'disetujui']);

        // refresh() wajib: status 'waiting' adalah default level database,
        // jadi instance hasil create() belum memegangnya di memori.
        return Service::create([
            'service_claim_id' => $claim->id,
            'product_id' => $claim->product_id,
            'customer_id' => $claim->customer_id,
        ])->refresh();
    }

    // KF-1: Kelola data produk & hak akses per role ----------------------

    public function test_kf1_admin_can_create_product_and_teknisi_is_forbidden(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.products.create'))
            ->assertOk();

        $this->actingAs($this->teknisi)
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    // KF-2: Generate QR unik + level koreksi Reed-Solomon ----------------

    public function test_kf2_product_gets_unique_stable_token_and_qr_svg(): void
    {
        $a = $this->makeProduct();
        $b = $this->makeProduct();

        $this->assertSame(48, strlen($a->qr_token));
        $this->assertNotSame($a->qr_token, $b->qr_token);

        $tokenBefore = $a->qr_token;
        $a->update(['name' => 'Nama Baru']);
        $this->assertSame($tokenBefore, $a->refresh()->qr_token);

        $svg = app(QrCodeService::class)->productSvg($a);
        $this->assertStringContainsString('<svg', $svg);

        // Level koreksi lain tetap bisa dibuat (bahan uji Fase 4.3).
        foreach (['L', 'M', 'Q', 'H'] as $level) {
            $this->assertStringContainsString('<svg', app(QrCodeService::class)->svg(url('/p/' . $a->qr_token), $level));
        }
    }

    // KF-3: Info produk & garansi via scan QR ----------------------------

    public function test_kf3_public_page_shows_product_and_hides_customer_data(): void
    {
        $service = $this->makeApprovedService();

        $this->get('/p/' . $service->product->qr_token)
            ->assertOk()
            ->assertSee($service->product->name)
            ->assertDontSee($service->customer->phone)
            ->assertDontSee($service->customer->address);

        $this->get('/p/token-yang-salah')->assertNotFound();
    }

    // KF-4: Form klaim digital -------------------------------------------

    public function test_kf4_customer_can_submit_claim_without_login(): void
    {
        Storage::fake('public');
        $product = $this->makeProduct();

        Livewire::test(ClaimForm::class, ['token' => $product->qr_token])
            ->set('name', 'Budi Santoso')
            ->set('phone', '081234567890')
            ->set('issue_description', 'Bor tidak berputar sama sekali.')
            ->set('purchase_proof', UploadedFile::fake()->image('nota.jpg'))
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('customers', ['phone' => '081234567890']);
        $this->assertDatabaseHas('service_claims', [
            'product_id' => $product->id,
            'status' => 'menunggu',
        ]);
    }

    public function test_kf4_second_active_claim_for_same_product_is_rejected(): void
    {
        $product = $this->makeProduct();
        $this->makeClaim($product, $this->makeCustomer());

        Livewire::test(ClaimForm::class, ['token' => $product->qr_token])
            ->set('name', 'Orang Lain')
            ->set('phone', '089999999999')
            ->set('issue_description', 'Keluhan kedua untuk produk sama.')
            ->set('purchase_proof', UploadedFile::fake()->image('nota.jpg'))
            ->call('submit');

        $this->assertDatabaseCount('service_claims', 1);
    }

    // KF-5: Validasi klaim oleh Admin -------------------------------------

    public function test_kf5_approve_creates_waiting_service_without_queue_yet(): void
    {
        $claim = $this->makeClaim($this->makeProduct(), $this->makeCustomer());

        Livewire::actingAs($this->admin)
            ->test(ClaimShow::class, ['claim' => $claim])
            ->call('approve')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('service_claims', ['id' => $claim->id, 'status' => 'disetujui']);
        $this->assertDatabaseHas('services', [
            'service_claim_id' => $claim->id,
            'status' => 'waiting',
            'received_at' => null,
            'queue_number' => null,
        ]);
    }

    public function test_kf5_reject_requires_reason(): void
    {
        $claim = $this->makeClaim($this->makeProduct(), $this->makeCustomer());

        Livewire::actingAs($this->admin)
            ->test(ClaimShow::class, ['claim' => $claim])
            ->call('reject')
            ->assertHasErrors('rejection_reason');

        Livewire::actingAs($this->admin)
            ->test(ClaimShow::class, ['claim' => $claim])
            ->set('rejection_reason', 'Bukti pembelian tidak terbaca.')
            ->call('reject')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('service_claims', ['id' => $claim->id, 'status' => 'ditolak']);
    }

    // KF-6: Antrean FCFS otomatis ------------------------------------------

    public function test_kf6_queue_numbers_follow_physical_receipt_order(): void
    {
        $first = $this->makeApprovedService();
        $second = $this->makeApprovedService();
        $queue = app(QueueService::class);

        // Barang kedua diterima lebih dulu -> dia nomor 1 (FCFS dari
        // penerimaan fisik, bukan dari urutan klaim dibuat).
        $queue->receive($second, $this->admin);
        $queue->receive($first, $this->admin);

        $this->assertSame(1, $second->refresh()->queue_number);
        $this->assertSame(2, $first->refresh()->queue_number);
        $this->assertNotNull($first->received_at);
    }

    // KF-7: Ubah status service -------------------------------------------

    public function test_kf7_valid_and_invalid_transitions(): void
    {
        $service = $this->makeApprovedService();
        app(QueueService::class)->receive($service, $this->admin);
        $statuses = app(ServiceStatusService::class);

        $statuses->transition($service, ServiceStatus::Progress, $this->teknisi);
        $this->assertSame($this->teknisi->id, $service->refresh()->technician_id);

        $statuses->transition($service, ServiceStatus::OnHold, $this->teknisi);
        $statuses->transition($service, ServiceStatus::Progress, $this->teknisi);
        $statuses->transition($service, ServiceStatus::Done, $this->teknisi);
        $this->assertNotNull($service->refresh()->completed_at);

        $this->expectException(\InvalidArgumentException::class);
        $statuses->transition($service, ServiceStatus::Progress, $this->teknisi);
    }

    public function test_kf7_proxy_records_who_pressed_and_on_behalf_of(): void
    {
        $service = $this->makeApprovedService();
        app(QueueService::class)->receive($service, $this->admin);

        app(ServiceStatusService::class)->transition(
            $service,
            ServiceStatus::Progress,
            $this->admin,
            $this->teknisi
        );

        $this->assertDatabaseHas('service_status_histories', [
            'service_id' => $service->id,
            'to_status' => 'progress',
            'changed_by' => $this->admin->id,
            'on_behalf_of' => $this->teknisi->id,
        ]);
        $this->assertSame($this->teknisi->id, $service->refresh()->technician_id);
    }

    public function test_kf7_pickup_requires_done_and_records_method(): void
    {
        $service = $this->makeApprovedService();
        app(QueueService::class)->receive($service, $this->admin);
        $statuses = app(ServiceStatusService::class);
        $statuses->transition($service, ServiceStatus::Progress, $this->teknisi);
        $statuses->transition($service, ServiceStatus::Done, $this->teknisi);

        $statuses->markPicked($service, 'ekspedisi', $this->admin);

        $service->refresh();
        $this->assertSame('picked', $service->status->value);
        $this->assertSame('ekspedisi', $service->pickup_method);
        $this->assertNotNull($service->picked_at);
    }

    // KF-8: Riwayat service tersimpan & tampil ------------------------------

    public function test_kf8_history_page_lists_services_and_public_history_exists(): void
    {
        $service = $this->makeApprovedService();
        app(QueueService::class)->receive($service, $this->admin);

        $this->actingAs($this->admin)
            ->get(route('admin.history'))
            ->assertOk()
            ->assertSee($service->product->name);

        $this->actingAs($this->teknisi)
            ->get(route('admin.history'))
            ->assertForbidden();

        $this->assertDatabaseHas('service_status_histories', [
            'service_id' => $service->id,
            'to_status' => 'waiting',
        ]);
    }

    // Registrasi publik memang tidak ada ------------------------------------

    public function test_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
