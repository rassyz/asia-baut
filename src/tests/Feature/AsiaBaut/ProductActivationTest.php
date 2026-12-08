<?php

namespace Tests\Feature\AsiaBaut;

use App\Livewire\Admin\ProductShow;
use App\Livewire\Public\ClaimForm;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceClaim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Aktivasi QR: QR dibuat saat produk didaftarkan (stok), tetapi baru
 * aktif saat produk pertama kali dibeli customer. Keputusan desain
 * di luar 8 KF dokumen, dicatat terbuka.
 */
class ProductActivationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    private function makeProduct(array $attrs = []): Product
    {
        return Product::create(array_merge([
            'code' => 'SKU-' . fake()->unique()->numerify('####'),
            'name' => 'Bor Listrik 13mm',
            'brand' => 'Tekiro',
            'purchase_date' => null,
            'warranty_months' => 12,
            'qr_correction_level' => 'H',
            'is_active' => false,
        ], $attrs));
    }

    public function test_activation_sets_purchase_date_and_starts_warranty(): void
    {
        $product = $this->makeProduct();

        $this->assertFalse($product->warrantyIsActive());

        Livewire::actingAs($this->admin)
            ->test(ProductShow::class, ['product' => $product])
            ->set('activationDate', now()->subMonth()->format('Y-m-d'))
            ->call('activate')
            ->assertHasNoErrors();

        $product->refresh();

        $this->assertTrue($product->is_active);
        $this->assertNotNull($product->activated_at);
        $this->assertTrue($product->warrantyIsActive());
    }

    public function test_inactive_product_shows_notice_and_claim_is_blocked(): void
    {
        $product = $this->makeProduct();

        $this->get(route('produk.show', $product->qr_token))
            ->assertOk()
            ->assertSee('Belum Diaktifkan');

        Livewire::test(ClaimForm::class, ['token' => $product->qr_token])
            ->call('submit')
            ->assertHasErrors('product');

        $this->assertDatabaseCount('service_claims', 0);
    }

    public function test_deactivation_is_blocked_while_service_is_running(): void
    {
        $product = $this->makeProduct([
            'is_active' => true,
            'purchase_date' => now()->subMonth()->toDateString(),
        ]);
        $customer = Customer::create(['name' => 'Budi Uji', 'phone' => '081200009999']);
        $claim = ServiceClaim::create([
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'issue_description' => 'Mesin tidak berputar sama sekali.',
            'purchase_proof_path' => 'klaim/bukti/uji.jpg',
            'status' => 'disetujui',
        ]);
        Service::create([
            'service_claim_id' => $claim->id,
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'status' => 'waiting',
            'received_at' => now(),
            'queue_number' => 1,
        ]);

        Livewire::actingAs($this->admin)
            ->test(ProductShow::class, ['product' => $product])
            ->call('deactivate');

        // Penolakan terbukti dari perilaku: produk tetap aktif. Isi pesan
        // flash-nya tidak diassert di sini karena data flash sesi pada
        // request Livewire sudah kedaluwarsa saat request selesai.
        $this->assertTrue($product->refresh()->is_active);
    }

    public function test_deactivation_succeeds_without_running_process(): void
    {
        $product = $this->makeProduct([
            'is_active' => true,
            'purchase_date' => now()->subMonth()->toDateString(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(ProductShow::class, ['product' => $product])
            ->call('deactivate');

        $this->assertFalse($product->refresh()->is_active);
    }
}
