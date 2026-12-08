<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

/**
 * Data demo yang ringkas + sinkron dengan database yang sudah ada.
 * Aman dijalankan berulang, TIDAK menghapus akun / data buatan pengguna sungguhan:
 *   - akun demo (admin, dokter, pasien) dipastikan ada, password direset, role & relasinya benar
 *   - data palsu bawaan seeder lama (Fase5Seeder & DemoDataSeeder versi lama) dirapikan
 *
 *   php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    private const STR_ANDI = '3173-0001-2020-0001';
    private const NIK_BUDI = '3276010101900001';

    /** Semua NIK / No. STR / kode obat hasil seeder lama, dipakai untuk mengenali data palsu. */
    private const NIK_LAMA = [
        '3276010101900001', '3276014202850002', '3276011503920003', '3276015004950004', '3276012005000005',
        '3276016006780006', '3276010107700007', '3276014808880008', '3276011009980009', '3276015510650010',
        '3276012011820011', '3276016012020012',
        '3201010101900001', '3201010202920002', '3201010303850003', '3201010404950004', '3201010505780005',
        '3201010606010006', '3201010707880007', '3201010808930008', '3201010909700009', '3201011010150010',
        '3201011111120011', '3201011212960012', '3201010113820013', '3201010214750014', '3201010315030015',
    ];
    private const STR_LAMA = [
        'STR-0001-2024', 'STR-0002-2024', 'STR-0003-2024',
        '3173-0001-2020-0001', '3173-0002-2019-0014', '3173-0003-2018-0027', '3173-0004-2021-0033',
    ];

    public function run(): void
    {
        // Pastikan role & akun demo ada (password123), lalu rapikan datanya.
        $this->call([RolePermissionSeeder::class, DemoUserSeeder::class]);

        mt_srand(2026);

        DB::transaction(function () {
            $this->bersihkan();
            $obat   = $this->obat();
            $dokter = $this->dokter();
            $pasien = $this->pasien();
            $jadwal = $this->jadwal($dokter);
            $this->kunjungan($pasien, $jadwal, $obat);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /** Hapus data palsu lama yang tidak terhubung ke akun dan tidak dipakai pengguna sungguhan. */
    private function bersihkan(): void
    {
        $demoIds = User::whereIn('email', ['admin@klinik.test', 'dokter@klinik.test', 'pasien@klinik.test'])->pluck('id');

        // Pasien milik akun sungguhan (hasil registrasi) tidak disentuh.
        $dilindungi = Patient::whereNotNull('user_id')->whereNotIn('user_id', $demoIds)->pluck('id');

        $pasienPalsu = Patient::whereIn('nik', self::NIK_LAMA)->whereNull('user_id')->pluck('id');
        $dokterPalsu = Doctor::whereIn('no_str', self::STR_LAMA)->whereNull('user_id')->pluck('id');

        Visit::where(fn ($q) => $q->whereIn('patient_id', $pasienPalsu)->orWhereIn('doctor_id', $dokterPalsu))
            ->whereNotIn('patient_id', $dilindungi)
            ->delete(); // rekam medis & resep ikut terhapus (cascade)

        Doctor::whereIn('id', $dokterPalsu)->whereDoesntHave('visits')->delete(); // jadwal ikut terhapus
        Patient::whereIn('id', $pasienPalsu)->whereDoesntHave('visits')->delete();

        // Obat di luar OBT-001..008 dihapus bila belum pernah diresepkan.
        Medicine::whereIn('kode', ['OBT-009', 'OBT-010', 'OBT-011', 'OBT-012'])
            ->whereNotIn('id', Prescription::select('medicine_id'))
            ->delete();
    }

    private function obat()
    {
        $data = [
            ['OBT-001', 'Paracetamol 500 mg', 'Analgesik',      'tablet', 200,  1000],
            ['OBT-002', 'Amoxicillin 500 mg', 'Antibiotik',     'kapsul', 150,  2500],
            ['OBT-003', 'Ibuprofen 400 mg',   'Antiinflamasi',  'tablet', 120,  1500],
            ['OBT-004', 'Cetirizine 10 mg',   'Antihistamin',   'tablet',  80,  2000],
            ['OBT-005', 'Omeprazole 20 mg',   'Antasida',       'kapsul',  60,  3000],
            ['OBT-006', 'Antasida DOEN',      'Antasida',       'tablet',  90,   800],
            ['OBT-007', 'Vitamin C 500 mg',   'Vitamin',        'tablet', 300,   700],
            ['OBT-008', 'Sirup Paracetamol',  'Analgesik anak', 'botol',    8, 15000], // stok menipis
        ];

        foreach ($data as [$kode, $nama, $jenis, $satuan, $stok, $harga]) {
            Medicine::updateOrCreate(['kode' => $kode], compact('nama', 'jenis', 'satuan', 'stok', 'harga'));
        }

        return Medicine::whereIn('kode', array_column($data, 0))->orderBy('kode')->get()->values();
    }

    /** Akun login demo (password123) dengan role tertentu. */
    private function akun(string $nama, string $email, string $role): User
    {
        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => $nama, 'password' => 'password123', 'email_verified_at' => now()]
        );
        $user->syncRoles([$role]);

        return $user;
    }

    private function dokter()
    {
        // Dokter demo: terhubung ke dokter@klinik.test, dipakai ulang bila sudah ada.
        $akun = User::where('email', 'dokter@klinik.test')->first();
        $d    = Doctor::where('user_id', $akun->id)->first() ?? new Doctor(['user_id' => $akun->id]);
        $bentrok = Doctor::where('no_str', self::STR_ANDI)->where('id', '!=', $d->id ?? 0)->exists();
        $d->fill([
            'nama' => 'dr. Andi Wijaya', 'spesialisasi' => 'Dokter Umum', 'no_hp' => '081234567801',
            'no_str' => $bentrok ? $d->no_str : self::STR_ANDI,
        ])->save();

        $lain = [
            ['dr. Rina Kusuma, Sp.A', 'Spesialis Anak', '3173-0002-2019-0014', '081234567802', 'rina@klinik.test'],
            ['drg. Maya Sari',        'Dokter Gigi',    '3173-0004-2021-0033', '081234567804', 'maya@klinik.test'],
        ];
        foreach ($lain as [$nama, $spesialisasi, $no_str, $no_hp, $email]) {
            $user_id = $this->akun($nama, $email, 'dokter')->id;
            Doctor::updateOrCreate(['no_str' => $no_str], compact('nama', 'spesialisasi', 'no_hp', 'user_id'));
        }

        return Doctor::whereIn('no_str', [self::STR_ANDI, '3173-0002-2019-0014', '3173-0004-2021-0033'])
            ->orWhere('user_id', $akun->id)->orderBy('id')->get()->unique('id')->values();
    }

    private function pasien()
    {
        // Pasien demo: terhubung ke pasien@klinik.test (nama sama dengan akunnya).
        $akun = User::where('email', 'pasien@klinik.test')->first();
        $p    = Patient::where('user_id', $akun->id)->first() ?? new Patient(['user_id' => $akun->id]);
        $bentrok = Patient::where('nik', self::NIK_BUDI)->where('id', '!=', $p->id ?? 0)->exists();
        $p->fill([
            'nama' => 'Budi Santoso', 'tanggal_lahir' => '1990-01-01', 'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Melati No. 12, Depok', 'no_hp' => '081234567801',
            'nik' => $bentrok ? $p->nik : self::NIK_BUDI,
        ])->save();

        $data = [
            ['Siti Aminah',    '3276014202850002', '1985-02-02', 'P', 'Jl. Kenanga No. 5, Depok',            '081234567802', 'siti@klinik.test'],
            ['Agus Pratama',   '3276011503920003', '1992-03-15', 'L', 'Jl. Mawar No. 21, Bogor',             '081234567803', 'agus@klinik.test'],
            ['Dewi Lestari',   '3276015004950004', '1995-04-10', 'P', 'Jl. Anggrek No. 8, Depok',            '081234567804', 'dewi@klinik.test'],
            ['Rizky Ramadhan', '3276012005000005', '2000-05-20', 'L', 'Jl. Cempaka No. 3, Jakarta Selatan',  '081234567805', 'rizky@klinik.test'],
            ['Nur Hidayati',   '3276016006780006', '1978-06-20', 'P', 'Jl. Dahlia No. 17, Depok',            '081234567806', 'nur@klinik.test'],
        ];
        $ids = [$p->id];
        foreach ($data as [$nama, $nik, $tanggal_lahir, $jenis_kelamin, $alamat, $no_hp, $email]) {
            $user_id = $this->akun($nama, $email, 'pasien')->id;
            $ids[] = Patient::updateOrCreate(['nik' => $nik], compact('nama', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'no_hp', 'user_id'))->id;
        }

        return Patient::whereIn('id', $ids)->orderBy('id')->get()->values();
    }

    private function jadwal($dokter)
    {
        $pola = [
            'dr. Andi Wijaya'       => [['Senin', '08:00', 12], ['Rabu', '13:00', 10], ['Jumat', '08:00', 10]],
            'dr. Rina Kusuma, Sp.A' => [['Selasa', '09:00', 10], ['Kamis', '09:00', 10], ['Sabtu', '08:00', 8]],
            'drg. Maya Sari'        => [['Selasa', '13:00', 8], ['Kamis', '13:00', 8], ['Sabtu', '09:00', 6]],
        ];
        $selesai = ['08:00' => '12:00', '13:00' => '16:00', '09:00' => '13:00'];

        foreach ($dokter as $d) {
            $rencana = $pola[$d->nama] ?? [];
            $kunci   = array_map(fn ($r) => $r[0].'|'.$r[1], $rencana);

            // Jadwal lama yang tidak ada di pola dibuang selama belum dipakai kunjungan.
            foreach ($d->schedules as $s) {
                if (! in_array($s->hari.'|'.substr($s->jam_mulai, 0, 5), $kunci, true) && ! $s->visits()->exists()) {
                    $s->delete();
                }
            }
            foreach ($rencana as [$hari, $mulai, $kuota]) {
                $jam = Schedule::where('doctor_id', $d->id)->where('hari', $hari)->where('jam_mulai', 'like', $mulai.'%')->first();
                if ($jam) {
                    $jam->update(['jam_selesai' => $selesai[$mulai], 'kuota' => $kuota]);
                } else {
                    Schedule::create(['doctor_id' => $d->id, 'hari' => $hari, 'jam_mulai' => $mulai,
                        'jam_selesai' => $selesai[$mulai], 'kuota' => $kuota]);
                }
            }
        }

        return Schedule::whereIn('doctor_id', $dokter->pluck('id'))->get();
    }

    private function kunjungan($pasien, $jadwal, $obat): void
    {
        // [keluhan, diagnosa, tindakan, indeks obat (0-7)]
        $keluhan = [
            ['Demam dan batuk 3 hari',        'Infeksi saluran pernapasan atas (ISPA)', 'Pemeriksaan fisik, edukasi istirahat', [0, 6]],
            ['Sakit kepala berulang',         'Cephalgia / tension headache',           'Pemeriksaan tekanan darah',           [0, 2]],
            ['Nyeri ulu hati setelah makan',  'Dispepsia',                              'Pemeriksaan abdomen',                 [4, 5]],
            ['Pilek dan bersin-bersin',       'Rinitis alergi',                         'Pemeriksaan hidung dan tenggorokan',  [3, 6]],
            ['Demam anak tidak turun 2 hari', 'Demam viral',                            'Pemeriksaan fisik anak',              [7, 0]],
            ['Pegal dan nyeri otot',          'Myalgia',                                'Pemeriksaan fisik',                   [2, 6]],
        ];
        $aturan = ['3 x 1 sesudah makan', '2 x 1 sesudah makan', '1 x 1 malam hari', '3 x 1 bila perlu'];

        $hariIni = Carbon::today();
        $urut    = 0;

        foreach (range(-7, 3) as $selisih) {
            $tanggal = $hariIni->copy()->addDays($selisih);
            $hari    = Schedule::hariDari($tanggal);

            foreach ($jadwal->where('hari', $hari) as $j) {
                // Lewati bila dokter ini sudah punya kunjungan pada tanggal tersebut.
                if (Visit::where('doctor_id', $j->doctor_id)->whereDate('tanggal', $tanggal)->exists()) {
                    continue;
                }

                $banyak = min($j->kuota, $selisih === 0 ? 3 : 2);

                for ($no = 1; $no <= $banyak; $no++) {
                    $p = $pasien[$urut++ % $pasien->count()]; // bergilir, jadi pasien demo pasti kebagian
                    $k = $keluhan[mt_rand(0, count($keluhan) - 1)];

                    $status = match (true) {
                        $selisih < 0   => ($no === 2 && mt_rand(1, 6) === 1) ? 'batal' : 'selesai',
                        $selisih === 0 => ['selesai', 'diperiksa', 'menunggu'][$no - 1] ?? 'menunggu',
                        default        => 'menunggu',
                    };

                    $visit = Visit::create([
                        'patient_id' => $p->id, 'doctor_id' => $j->doctor_id, 'schedule_id' => $j->id,
                        'tanggal' => $tanggal->toDateString(), 'no_antrian' => $no,
                        'keluhan' => $k[0], 'status' => $status,
                    ]);

                    if ($status === 'selesai') {
                        $rm = MedicalRecord::create([
                            'visit_id' => $visit->id, 'diagnosa' => $k[1], 'tindakan' => $k[2],
                            'catatan'  => 'Pasien disarankan kontrol bila keluhan belum membaik dalam 3 hari.',
                        ]);
                        foreach ($k[3] as $indeks) {
                            Prescription::create([
                                'medical_record_id' => $rm->id,
                                'medicine_id'       => $obat[$indeks]->id,
                                'jumlah'            => mt_rand(1, 3),
                                'aturan_pakai'      => $aturan[mt_rand(0, 3)],
                            ]);
                        }
                    }
                }
            }
        }
    }
}
