<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class VisitSeeder extends Seeder
{
    /** Jalankan: php artisan db:seed --class=VisitSeeder. Dilewati bila data kunjungan sudah ada. */
    public function run(): void
    {
        if (Visit::exists()) {
            return;
        }

        $pasien = Patient::orderBy('id')->get();
        $dokter = Doctor::with('schedules')->orderBy('id')->get();
        $obat   = Medicine::orderBy('id')->get();

        if ($pasien->isEmpty() || $dokter->isEmpty() || $obat->isEmpty()) {
            return;
        }

        $antrian = [];
        $buat = function (Doctor $d, Carbon $mulai, int $arah, Patient $p, string $status, string $keluhan) use (&$antrian) {
            $t = $mulai->copy();
            for ($i = 0; $i < 14; $i++, $t->addDays($arah)) {
                $jadwal = $d->schedules->firstWhere('hari', Schedule::hariDari($t));
                if ($jadwal) {
                    $kunci = $d->id.'|'.$t->toDateString();
                    $antrian[$kunci] = ($antrian[$kunci] ?? 0) + 1;

                    return Visit::create([
                        'patient_id'  => $p->id,
                        'doctor_id'   => $d->id,
                        'schedule_id' => $jadwal->id,
                        'tanggal'     => $t->toDateString(),
                        'no_antrian'  => $antrian[$kunci],
                        'keluhan'     => $keluhan,
                        'status'      => $status,
                    ]);
                }
            }

            return null;
        };

        $keluhan = ['Demam dan batuk', 'Sakit kepala sejak 2 hari', 'Nyeri perut', 'Gatal pada kulit',
                    'Sakit gigi', 'Pilek dan bersin', 'Kontrol rutin', 'Mual dan muntah'];
        $diagnosa = ['Infeksi saluran pernapasan akut', 'Cephalgia', 'Gastritis', 'Dermatitis alergi',
                     'Pulpitis', 'Rhinitis alergi', 'Hipertensi terkontrol', 'Gastroenteritis'];
        $aturan = ['3 x 1 sesudah makan', '2 x 1 sesudah makan', '1 x 1 malam hari', '3 x 1 bila perlu'];

        // Riwayat 18 hari ke belakang
        for ($i = 0; $i < 18; $i++) {
            $d = $dokter[$i % $dokter->count()];
            $status = ($i % 6 === 5) ? 'batal' : 'selesai';
            $v = $buat($d, Carbon::today()->subDays($i + 1), -1, $pasien[$i % $pasien->count()], $status, $keluhan[$i % count($keluhan)]);

            if ($v && $status === 'selesai') {
                $rm = MedicalRecord::create([
                    'visit_id' => $v->id,
                    'diagnosa' => $diagnosa[$i % count($diagnosa)],
                    'tindakan' => 'Pemeriksaan fisik dan edukasi pasien',
                    'catatan'  => 'Istirahat cukup, kontrol bila keluhan berlanjut.',
                ]);
                foreach ([$i % $obat->count(), ($i + 3) % $obat->count()] as $k => $idx) {
                    $rm->prescriptions()->create([
                        'medicine_id'  => $obat[$idx]->id,
                        'jumlah'       => 6 + $k * 4,
                        'aturan_pakai' => $aturan[($i + $k) % count($aturan)],
                    ]);
                }
            }
        }

        // Hari ini (bila ada jadwal) dan kunjungan mendatang
        foreach ([0, 1] as $i) {
            $buat($dokter[$i % $dokter->count()], Carbon::today(), 1, $pasien[($i + 4) % $pasien->count()],
                  $i === 0 ? 'diperiksa' : 'menunggu', $keluhan[($i + 2) % count($keluhan)]);
        }
        for ($i = 0; $i < 4; $i++) {
            $buat($dokter[$i % $dokter->count()], Carbon::today()->addDays($i + 1), 1,
                  $pasien[($i + 6) % $pasien->count()], 'menunggu', $keluhan[($i + 5) % count($keluhan)]);
        }
    }
}
