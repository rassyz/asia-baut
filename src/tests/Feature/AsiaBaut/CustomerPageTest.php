<?php

namespace Tests\Feature\AsiaBaut;

use App\Livewire\Admin\CustomerShow;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Page Customers Admin — penutup pemetaan KF-1 (kelola data customer).
 */
class CustomerPageTest extends TestCase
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

    public function test_admin_can_view_customer_list_and_detail(): void
    {
        $customer = Customer::create([
            'name' => 'Budi Uji',
            'phone' => '081200001111',
            'email' => 'budi@example.test',
            'address' => 'Jl. Uji No. 1',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.customers.index'))
            ->assertOk()
            ->assertSee('Budi Uji');

        $this->actingAs($this->admin)
            ->get(route('admin.customers.show', $customer))
            ->assertOk()
            ->assertSee('081200001111');
    }

    public function test_admin_can_update_customer_and_phone_must_be_unique(): void
    {
        $customer = Customer::create(['name' => 'Budi Uji', 'phone' => '081200001111']);
        Customer::create(['name' => 'Sari Uji', 'phone' => '081200002222']);

        Livewire::actingAs($this->admin)
            ->test(CustomerShow::class, ['customer' => $customer])
            ->set('phone', '081200003333')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'phone' => '081200003333']);

        Livewire::actingAs($this->admin)
            ->test(CustomerShow::class, ['customer' => $customer])
            ->set('phone', '081200002222')
            ->call('save')
            ->assertHasErrors('phone');
    }

    public function test_teknisi_cannot_access_customer_pages(): void
    {
        $customer = Customer::create(['name' => 'Budi Uji', 'phone' => '081200001111']);

        $this->actingAs($this->teknisi)
            ->get(route('admin.customers.index'))
            ->assertForbidden();

        $this->actingAs($this->teknisi)
            ->get(route('admin.customers.show', $customer))
            ->assertForbidden();
    }
}
