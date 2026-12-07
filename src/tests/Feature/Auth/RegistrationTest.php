<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Sistem ini TIDAK memiliki registrasi publik: akun hanya Admin dan
 * Teknisi yang dibuat oleh Admin (keputusan desain Fase 1.3, route
 * register dicabut dari Fortify). Test bawaan starter kit yang
 * mengharapkan halaman register diganti test yang mengunci perilaku
 * sebaliknya: register harus tetap tidak tersedia.
 */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_new_users_cannot_register(): void
    {
        $this->post('/register', [
            'name' => 'Orang Asing',
            'email' => 'asing@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['email' => 'asing@example.test']);
    }
}
