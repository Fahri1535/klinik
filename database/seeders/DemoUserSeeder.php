<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['Admin Klinik',     'admin@klinik.test',  'admin'],
            ['dr. Andi Wijaya',  'dokter@klinik.test', 'dokter'],
            ['Budi Santoso',     'pasien@klinik.test', 'pasien'],
        ];

        foreach ($akun as [$nama, $email, $role]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $nama, 'password' => 'password123', 'email_verified_at' => now()]
            );
            $user->syncRoles([$role]);
        }
    }
}
