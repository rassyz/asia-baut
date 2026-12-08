<?php

namespace Tests\Feature\AsiaBaut;

use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ServiceClaim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Berkas klaim (bukti pembelian & video unboxing) tersimpan di disk
 * privat dan hanya dapat dibuka Admin lewat route khusus.
 */
class ClaimFileTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $email, UserRole $role): User
    {
        $user = new User;
        $user->name = 'Pengguna ' . $email;
        $user->email = $email;
        $user->role = $role;
        $user->password = 'password';
        $user->email_verified_at = now();
        $user->is_active = true;
        $user->save();

        return $user;
    }

    private function buatKlaimDenganBerkas(): ServiceClaim
    {
        Storage::fake('local');
        Storage::put('klaim/bukti/bukti.jpg', 'isi-bukti');
        Storage::put('klaim/unboxing/video.mp4', 'isi-video');

        $customer = new Customer;
        $customer->name = 'Pelanggan Uji';
        $customer->phone = '081200000001';
        $customer->save();

        $product = new Product;
        $product->code = 'UJI-BERKAS-1';
        $product->name = 'Produk Uji Berkas';
        $product->purchase_date = now()->subMonth();
        $product->warranty_months = 12;
        $product->is_active = true;
        $product->activated_at = now()->subMonth();
        $product->save();

        $claim = new ServiceClaim;
        $claim->customer_id = $customer->id;
        $claim->product_id = $product->id;
        $claim->issue_description = 'Produk tidak berfungsi.';
        $claim->purchase_proof_path = 'klaim/bukti/bukti.jpg';
        $claim->unboxing_video_path = 'klaim/unboxing/video.mp4';
        $claim->save();

        return $claim;
    }

    public function test_admin_can_open_claim_files(): void
    {
        $admin = $this->buatUser('admin@asiabaut.test', UserRole::Admin);
        $claim = $this->buatKlaimDenganBerkas();

        $this->actingAs($admin)
            ->get(route('admin.claims.berkas', [$claim, 'bukti']))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.claims.berkas', [$claim, 'unboxing']))
            ->assertOk();
    }

    public function test_teknisi_and_guest_cannot_open_claim_files(): void
    {
        $teknisi = $this->buatUser('teknisi@asiabaut.test', UserRole::Teknisi);
        $claim = $this->buatKlaimDenganBerkas();

        $this->actingAs($teknisi)
            ->get(route('admin.claims.berkas', [$claim, 'bukti']))
            ->assertForbidden();

        Auth::logout();

        $this->get(route('admin.claims.berkas', [$claim, 'bukti']))
            ->assertRedirect('/login');
    }

    public function test_missing_claim_file_returns_404(): void
    {
        $admin = $this->buatUser('admin@asiabaut.test', UserRole::Admin);
        $claim = $this->buatKlaimDenganBerkas();
        $claim->unboxing_video_path = null;
        $claim->save();

        $this->actingAs($admin)
            ->get(route('admin.claims.berkas', [$claim, 'unboxing']))
            ->assertNotFound();
    }

    public function test_new_claim_upload_is_stored_on_private_disk(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $product = new Product;
        $product->code = 'UJI-BERKAS-2';
        $product->name = 'Produk Uji Unggah';
        $product->purchase_date = now()->subMonth();
        $product->warranty_months = 12;
        $product->is_active = true;
        $product->activated_at = now()->subMonth();
        $product->save();

        $file = \Illuminate\Http\UploadedFile::fake()->image('bukti.jpg');

        \Livewire\Livewire::test(\App\Livewire\Public\ClaimForm::class, ['token' => $product->qr_token])
            ->set('name', 'Pelanggan Unggah')
            ->set('phone', '081200000002')
            ->set('issue_description', 'Produk bermasalah sejak kemarin.')
            ->set('purchase_proof', $file)
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertTrue(Storage::disk('local')->exists('klaim/bukti/' . $file->hashName()));
        $this->assertFalse(Storage::disk('public')->exists('klaim/bukti/' . $file->hashName()));
    }
}
