<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun demo lokal untuk pengembangan. Password keduanya: "password".
        // WAJIB diganti sebelum aplikasi dipakai di luar lingkungan lokal.
        User::updateOrCreate(
            ['email' => 'admin@asiabaut.test'],
            [
                'name' => 'Admin Asia Baut',
                'password' => 'password',
                'role' => UserRole::Admin,
            ],
        );

        User::updateOrCreate(
            ['email' => 'teknisi@asiabaut.test'],
            [
                'name' => 'Teknisi Demo',
                'password' => 'password',
                'role' => UserRole::Teknisi,
            ],
        );
    }
}
