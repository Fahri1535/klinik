<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /** Jalankan: php artisan db:seed --class=DoctorSeeder (aman diulang) */
    public function run(): void
    {
        $akunDemo = User::where('email', 'dokter@klinik.test')->first();

        $data = [
            ['dr. Ahmad Fauzi',         'Dokter Umum',   'STR-0001-2024', '081311110001',
                ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'], '08:00', '12:00', 20],
            ['dr. Ratna Kusumawati, Sp.A', 'Spesialis Anak', 'STR-0002-2024', '081311110002',
                ['Selasa', 'Kamis', 'Sabtu'], '09:00', '13:00', 15],
            ['drg. Bima Prakoso',       'Dokter Gigi',   'STR-0003-2024', '081311110003',
                ['Senin', 'Rabu', 'Jumat'], '13:00', '17:00', 10],
        ];

        foreach ($data as $i => [$nama, $spes, $str, $hp, $hari, $mulai, $selesai, $kuota]) {
            $dokter = Doctor::updateOrCreate(
                ['no_str' => $str],
                [
                    'nama'         => $nama,
                    'spesialisasi' => $spes,
                    'no_hp'        => $hp,
                    // Dokter pertama dihubungkan ke akun demo.
                    'user_id'      => ($i === 0 && $akunDemo) ? $akunDemo->id : null,
                ]
            );

            foreach ($hari as $h) {
                Schedule::updateOrCreate(
                    ['doctor_id' => $dokter->id, 'hari' => $h],
                    ['jam_mulai' => $mulai, 'jam_selesai' => $selesai, 'kuota' => $kuota]
                );
            }
        }
    }
}
