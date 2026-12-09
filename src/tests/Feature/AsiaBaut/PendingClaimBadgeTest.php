<?php

namespace Tests\Feature\AsiaBaut;

use App\Enums\ClaimStatus;
use App\Livewire\PendingClaimBadge;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ServiceClaim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Lencana jumlah klaim menunggu pada menu Klaim sidebar.
 */
class PendingClaimBadgeTest extends TestCase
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

    private function buatKlaim(ClaimStatus $status, string $kodeProduk): ServiceClaim
    {
        $customer = Customer::create([
            'name' => 'Customer ' . $kodeProduk,
            'phone' => '0813' . str_pad((string) abs(crc32($kodeProduk) % 100000000), 8, '0', STR_PAD_LEFT),
        ]);
        $product = Product::create([
            'code' => $kodeProduk,
            'name' => 'Produk ' . $kodeProduk,
        ]);

        return ServiceClaim::create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'issue_description' => 'Keluhan uji untuk lencana klaim.',
            'purchase_proof_path' => 'klaim/bukti/uji.jpg',
            'status' => $status,
        ]);
    }

    public function test_badge_counts_only_pending_claims(): void
    {
        $this->buatKlaim(ClaimStatus::Menunggu, 'BDG-001');
        $this->buatKlaim(ClaimStatus::Menunggu, 'BDG-002');
        $this->buatKlaim(ClaimStatus::Disetujui, 'BDG-003');
        $this->buatKlaim(ClaimStatus::Ditolak, 'BDG-004');

        $this->actingAs($this->admin);

        Livewire::test(PendingClaimBadge::class)
            ->assertSee('2 klaim menunggu validasi');
    }

    public function test_badge_hidden_when_no_pending_claims(): void
    {
        $this->buatKlaim(ClaimStatus::Disetujui, 'BDG-101');

        $this->actingAs($this->admin);

        Livewire::test(PendingClaimBadge::class)
            ->assertDontSee('klaim menunggu validasi');
    }

    public function test_badge_appears_in_admin_layout_but_not_teknisi(): void
    {
        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeLivewire(PendingClaimBadge::class);

        $this->actingAs($this->teknisi)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSeeLivewire(PendingClaimBadge::class);
    }
}
