<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /** Jalankan: php artisan db:seed --class=PatientSeeder  (aman dijalankan berulang) */
    public function run(): void
    {
        $akunDemo = User::where('email', 'pasien@klinik.test')->first();

        $data = [
            ['Budi Santoso',     '3276010101900001', '1990-01-01', 'L', 'Jl. Melati No. 12, Depok',          '081234567801'],
            ['Siti Aminah',      '3276014202850002', '1985-02-02', 'P', 'Jl. Kenanga No. 5, Depok',          '081234567802'],
            ['Agus Pratama',     '3276011503920003', '1992-03-15', 'L', 'Jl. Mawar No. 21, Bogor',           '081234567803'],
            ['Dewi Lestari',     '3276015004950004', '1995-04-10', 'P', 'Jl. Anggrek No. 8, Depok',          '081234567804'],
            ['Rizky Ramadhan',   '3276012005000005', '2000-05-20', 'L', 'Jl. Cempaka No. 3, Jakarta Selatan', '081234567805'],
            ['Nur Hidayati',     '3276016006780006', '1978-06-20', 'P', 'Jl. Dahlia No. 17, Depok',          '081234567806'],
            ['Hendra Gunawan',   '3276010107700007', '1970-07-01', 'L', 'Jl. Flamboyan No. 9, Bogor',        '081234567807'],
            ['Maya Sari',        '3276014808880008', '1988-08-08', 'P', 'Jl. Teratai No. 14, Depok',         '081234567808'],
            ['Fajar Nugroho',    '3276011009980009', '1998-09-10', 'L', 'Jl. Sakura No. 6, Tangerang',       '081234567809'],
            ['Lina Marlina',     '3276015510650010', '1965-10-15', 'P', 'Jl. Bougenville No. 2, Depok',      '081234567810'],
            ['Eko Prasetyo',     '3276012011820011', '1982-11-20', 'L', 'Jl. Kamboja No. 11, Bekasi',        '081234567811'],
            ['Rina Wulandari',   '3276016012020012', '2002-12-20', 'P', 'Jl. Seruni No. 19, Depok',          '081234567812'],
        ];

        foreach ($data as $i => [$nama, $nik, $lahir, $jk, $alamat, $hp]) {
            Patient::updateOrCreate(
                ['nik' => $nik],
                [
                    'nama'          => $nama,
                    'tanggal_lahir' => $lahir,
                    'jenis_kelamin' => $jk,
                    'alamat'        => $alamat,
                    'no_hp'         => $hp,
                    // Pasien pertama dihubungkan ke akun demo supaya bisa dicoba dari sisi pasien.
                    'user_id'       => ($i === 0 && $akunDemo) ? $akunDemo->id : null,
                ]
            );
        }
    }
}
