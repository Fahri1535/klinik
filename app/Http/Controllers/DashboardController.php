<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Visit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $role = $request->user()->getRoleNames()->first();

        abort_unless(in_array($role, ['admin', 'dokter', 'pasien'], true), 403);

        $data = match ($role) {
            'admin'  => $this->dataAdmin(),
            'dokter' => $this->dataDokter(),
            'pasien' => $this->dataPasien(),
        };

        return view("dashboard.$role", $data);
    }

    // Semua data diambil dari database dan dibatasi sesuai role:
    // admin = semua, dokter = hanya kunjungan miliknya, pasien = hanya kunjungan miliknya.

    private function dataAdmin(): array
    {
        $hariIni = now('Asia/Jakarta');

        $kunjunganTerbaru = Visit::with(['patient', 'doctor'])
            ->orderByDesc('tanggal')->orderByDesc('id')->limit(5)->get()
            ->map(fn ($v) => [
                'pasien'  => $v->patient->nama,
                'dokter'  => $v->doctor->nama,
                'tanggal' => $v->tanggal,
                'status'  => $v->status,
            ])->all();

        $obatMenipis = Medicine::menipis()->orderBy('stok')->limit(5)->get()
            ->map(fn ($m) => ['nama' => $m->nama, 'satuan' => $m->satuan, 'stok' => $m->stok])->all();

        // Jumlah kunjungan 7 hari terakhir (hari paling lama -> hari ini)
        $awal = $hariIni->copy()->subDays(6)->startOfDay();
        $perHari = Visit::where('tanggal', '>=', $awal->toDateString())
            ->selectRaw('tanggal, COUNT(*) as jumlah')->groupBy('tanggal')
            ->pluck('jumlah', 'tanggal');
        $grafik = [];
        for ($i = 6; $i >= 0; $i--) {
            $hari = $hariIni->copy()->subDays($i);
            $grafik[] = [
                'label'  => $hari->locale('id')->translatedFormat('D'),
                'jumlah' => (int) ($perHari[$hari->toDateString()] ?? 0),
            ];
        }

        return [
            'totalPasien'       => Patient::count(),
            'totalDokter'       => Doctor::count(),
            'kunjunganHariIni'  => Visit::whereDate('tanggal', $hariIni->toDateString())->count(),
            'kunjunganTerbaru'  => $kunjunganTerbaru,
            'obatMenipis'       => $obatMenipis,
            'grafik'            => $grafik,
        ];
    }

    private function dataDokter(): array
    {
        $dokter = Doctor::where('user_id', auth()->id())->first();
        $hariIni = now('Asia/Jakarta');

        $antrian = $dokter
            ? Visit::with('patient')->where('doctor_id', $dokter->id)
                ->whereDate('tanggal', $hariIni->toDateString())
                ->orderBy('no_antrian')->get()
                ->map(fn ($v) => [
                    'no'      => $v->no_antrian,
                    'pasien'  => $v->patient->nama,
                    'keluhan' => $v->keluhan,
                    'status'  => $v->status,
                ])->all()
            : [];

        $hitung = fn (string $s) => count(array_filter($antrian, fn ($a) => $a['status'] === $s));

        return [
            'pasienHariIni' => count($antrian),
            'menunggu'      => $hitung('menunggu'),
            'selesai'       => $hitung('selesai'),
            'antrian'       => $antrian,
            'jadwal'        => $this->jadwalDokterLogin(),
            'hariIni'       => $hariIni->locale('id')->isoFormat('dddd'),
        ];
    }

    /** Jadwal praktik dokter yang sedang login (kosong bila akunnya belum terhubung ke data dokter). */
    private function jadwalDokterLogin(): array
    {
        $dokter = Doctor::where('user_id', auth()->id())->first();

        if (! $dokter) {
            return [];
        }

        $urutHari = "CASE hari ".collect(Schedule::HARI)->map(fn ($h, $i) => "WHEN '{$h}' THEN {$i}")->implode(' ')." ELSE 99 END";

        return $dokter->schedules()
            ->orderByRaw($urutHari)
            ->orderBy('jam_mulai')
            ->get()
            ->map(fn ($s) => [
                'hari' => $s->hari,
                'jam'  => str_replace(':', '.', $s->jam_mulai_hm).' - '.str_replace(':', '.', $s->jam_selesai_hm),
            ])
            ->all();
    }

    private function dataPasien(): array
    {
        $pasien = Patient::where('user_id', auth()->id())->first();

        $kunjungan = $pasien
            ? Visit::with('doctor')->where('patient_id', $pasien->id)
                ->orderByDesc('tanggal')->orderByDesc('id')->get()
            : collect();

        $riwayat = $kunjungan->take(10)->map(fn ($v) => [
            'tanggal'    => $v->tanggal,
            'dokter'     => $v->doctor->nama,
            'status'     => $v->status,
            'no_antrian' => $v->no_antrian,
        ])->all();

        $berikutnya = $kunjungan
            ->filter(fn ($v) => $v->status === 'menunggu' && $v->tanggal->gte(today()))
            ->sortBy('tanggal')->first();

        return [
            'riwayat'             => $riwayat,
            'totalKunjungan'      => $kunjungan->count(),
            'kunjunganBerikutnya' => $berikutnya ? [
                'tanggal'    => $berikutnya->tanggal,
                'dokter'     => $berikutnya->doctor->nama,
                'status'     => $berikutnya->status,
                'no_antrian' => $berikutnya->no_antrian,
            ] : null,
        ];
    }
}
