<?php

namespace Tests\Feature\AsiaBaut;

use App\Enums\UserRole;
use App\Livewire\Admin\StaffForm;
use App\Livewire\Admin\StaffIndex;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * KF-1: kelola data admin & teknisi — page Kelola Staf.
 */
class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    private function buatStaf(string $email, UserRole $role, bool $aktif = true): User
    {
        $user = new User;
        $user->name = 'Staf ' . $email;
        $user->email = $email;
        $user->role = $role;
        $user->password = 'password';
        $user->email_verified_at = now();
        $user->is_active = $aktif;
        $user->save();

        return $user;
    }

    public function test_admin_can_view_staff_list(): void
    {
        $admin = $this->buatStaf('admin@asiabaut.test', UserRole::Admin);
        $this->buatStaf('teknisi@asiabaut.test', UserRole::Teknisi);

        $this->actingAs($admin)
            ->get('/admin/staf')
            ->assertOk()
            ->assertSee('teknisi@asiabaut.test');
    }

    public function test_teknisi_cannot_access_staff_pages(): void
    {
        $teknisi = $this->buatStaf('teknisi@asiabaut.test', UserRole::Teknisi);

        $this->actingAs($teknisi)->get('/admin/staf')->assertForbidden();
        $this->actingAs($teknisi)->get('/admin/staf/buat')->assertForbidden();
    }

    public function test_admin_can_create_staff_account_ready_to_login(): void
    {
        $admin = $this->buatStaf('admin@asiabaut.test', UserRole::Admin);
        $this->actingAs($admin);

        Livewire::test(StaffForm::class)
            ->set('name', 'Budi Santoso')
            ->set('email', 'budi@asiabaut.test')
            ->set('role', 'teknisi')
            ->set('password', 'password-baru-123')
            ->set('password_confirmation', 'password-baru-123')
            ->call('save')
            ->assertHasNoErrors();

        $budi = User::where('email', 'budi@asiabaut.test')->first();
        $this->assertNotNull($budi);
        $this->assertSame(UserRole::Teknisi, $budi->role);
        $this->assertTrue($budi->is_active);
        $this->assertNotNull($budi->email_verified_at);
        $this->assertTrue(Hash::check('password-baru-123', $budi->password));
    }

    public function test_admin_can_deactivate_staff_and_deactivated_user_cannot_login(): void
    {
        $admin = $this->buatStaf('admin@asiabaut.test', UserRole::Admin);
        $teknisi = $this->buatStaf('teknisi@asiabaut.test', UserRole::Teknisi);
        $this->actingAs($admin);

        Livewire::test(StaffIndex::class)->call('toggleActive', $teknisi->id);

        $this->assertFalse($teknisi->refresh()->is_active);

        Auth::logout();

        $this->post('/login', [
            'email' => 'teknisi@asiabaut.test',
            'password' => 'password',
        ]);

        $this->assertGuest();
    }

    public function test_admin_cannot_deactivate_self(): void
    {
        $admin = $this->buatStaf('admin@asiabaut.test', UserRole::Admin);
        $this->actingAs($admin);

        Livewire::test(StaffIndex::class)->call('toggleActive', $admin->id);

        $this->assertTrue($admin->refresh()->is_active);
    }

    public function test_admin_cannot_change_own_role(): void
    {
        $admin = $this->buatStaf('admin@asiabaut.test', UserRole::Admin);
        $this->actingAs($admin);

        Livewire::test(StaffForm::class, ['user' => $admin])
            ->set('role', 'teknisi')
            ->call('save')
            ->assertHasErrors('role');

        $this->assertSame(UserRole::Admin, $admin->refresh()->role);
    }

    public function test_deactivated_user_with_active_session_is_logged_out(): void
    {
        $nonaktif = $this->buatStaf('nonaktif@asiabaut.test', UserRole::Teknisi, aktif: false);

        $this->actingAs($nonaktif)
            ->get('/dashboard')
            ->assertRedirect('/login');
    }
}
