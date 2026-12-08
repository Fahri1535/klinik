<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticController extends Controller
{
    /** Pilihan rentang (hari) yang boleh dipakai. */
    public const RENTANG = [7, 30, 90];

    public function __invoke(Request $request)
    {
        $rentang = (int) $request->query('rentang', 7);
        if (! in_array($rentang, self::RENTANG, true)) {
            $rentang = 7;
        }

        $hariIni = now('Asia/Jakarta');
        $awal    = $hariIni->copy()->subDays($rentang - 1)->startOfDay();
        $akhir   = $hariIni->copy()->endOfDay();
        $rentangTgl = [$awal->toDateString(), $akhir->toDateString()];

        $visits = fn () => Visit::whereBetween('tanggal', $rentangTgl);

        // Grafik harian
        $perHari = $visits()->selectRaw('tanggal, COUNT(*) as jumlah')->groupBy('tanggal')->pluck('jumlah', 'tanggal');
        $grafik = [];
        for ($i = $rentang - 1; $i >= 0; $i--) {
            $hari = $hariIni->copy()->subDays($i)->locale('id');
            $grafik[] = [
                'label'   => $rentang <= 7 ? $hari->translatedFormat('D') : $hari->translatedFormat('j M'),
                'tanggal' => $hari->translatedFormat('l, j F Y'),
                'jumlah'  => (int) ($perHari[$hari->toDateString()] ?? 0),
            ];
        }

        // Ringkasan
        $perStatus = $visits()->selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');
        $status = [];
        foreach (Visit::STATUS as $s) {
            $status[$s] = (int) ($perStatus[$s] ?? 0);
        }
        $total = array_sum($status);

        $tersibuk = collect($grafik)->sortByDesc('jumlah')->first();

        // Kunjungan per dokter
        $dokterRows = $visits()
            ->selectRaw("doctor_id, COUNT(*) as jumlah, SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai")
            ->groupBy('doctor_id')->orderByDesc('jumlah')->limit(5)->get();
        $namaDokter = Doctor::whereIn('id', $dokterRows->pluck('doctor_id'))->get()->keyBy('id');
        $perDokter = $dokterRows->map(fn ($r) => [
            'nama'    => $namaDokter[$r->doctor_id]->nama ?? '-',
            'spesial' => $namaDokter[$r->doctor_id]->spesialisasi ?? null,
            'jumlah'  => (int) $r->jumlah,
            'selesai' => (int) $r->selesai,
        ])->all();

        // Diagnosa terbanyak
        $diagnosa = MedicalRecord::join('visits', 'visits.id', '=', 'medical_records.visit_id')
            ->whereBetween('visits.tanggal', $rentangTgl)
            ->whereNotNull('medical_records.diagnosa')->where('medical_records.diagnosa', '!=', '')
            ->selectRaw('TRIM(medical_records.diagnosa) as nama, COUNT(*) as jumlah')
            ->groupBy(DB::raw('TRIM(medical_records.diagnosa)'))
            ->orderByDesc('jumlah')->limit(5)->get()
            ->map(fn ($r) => ['nama' => $r->nama, 'jumlah' => (int) $r->jumlah])->all();

        // Obat paling banyak diresepkan
        $obat = Prescription::join('medical_records', 'medical_records.id', '=', 'prescriptions.medical_record_id')
            ->join('visits', 'visits.id', '=', 'medical_records.visit_id')
            ->join('medicines', 'medicines.id', '=', 'prescriptions.medicine_id')
            ->whereBetween('visits.tanggal', $rentangTgl)
            ->selectRaw('medicines.nama, medicines.satuan, SUM(prescriptions.jumlah) as jumlah')
            ->groupBy('medicines.id', 'medicines.nama', 'medicines.satuan')
            ->orderByDesc('jumlah')->limit(5)->get()
            ->map(fn ($r) => ['nama' => $r->nama, 'satuan' => $r->satuan, 'jumlah' => (int) $r->jumlah])->all();

        // Pasien: pasien baru & komposisi jenis kelamin (yang berkunjung pada rentang ini)
        $pasienBaru = Patient::whereBetween('created_at', [$awal, $akhir])->count();
        $gender = Patient::whereIn('id', $visits()->select('patient_id'))
            ->selectRaw('jenis_kelamin, COUNT(*) as jumlah')->groupBy('jenis_kelamin')->pluck('jumlah', 'jenis_kelamin');

        return view('statistics.index', [
            'rentang'    => $rentang,
            'awal'       => $awal,
            'akhir'      => $akhir,
            'total'      => $total,
            'rataRata'   => round($total / $rentang, 1),
            'status'     => $status,
            'grafik'     => $grafik,
            'tersibuk'   => $tersibuk,
            'perDokter'  => $perDokter,
            'diagnosa'   => $diagnosa,
            'obat'       => $obat,
            'pasienBaru' => $pasienBaru,
            'gender'     => ['L' => (int) ($gender['L'] ?? 0), 'P' => (int) ($gender['P'] ?? 0)],
        ]);
    }
}
