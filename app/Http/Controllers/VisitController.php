<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitRequest;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Visit;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitController extends Controller
{
    // index, show, status -> admin, dokter, pasien (data dibatasi per role)
    // create, store       -> admin, pasien
    // edit, update, destroy -> admin

    public function index(Request $request)
    {
        $user = $request->user();
        $kata = trim((string) $request->query('q'));

        $visits = Visit::with(['patient', 'doctor', 'medicalRecord'])
            ->dapatDilihat($user)
            ->when($request->query('tanggal'), fn ($q, $t) => $q->whereDate('tanggal', $t))
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($kata !== '', fn ($q) => $q->whereHas('patient', fn ($p) => $p->cari($kata)))
            ->tap(fn ($q) => $this->urutkan($q, $request, [
                'no_antrian' => 'no_antrian', 'tanggal' => 'tanggal', 'keluhan' => 'keluhan', 'status' => 'status',
                'pasien' => fn ($q, $d) => $q->orderBy(Patient::select('nama')->whereColumn('patients.id', 'visits.patient_id'), $d),
                'dokter' => fn ($q, $d) => $q->orderBy(Doctor::select('nama')->whereColumn('doctors.id', 'visits.doctor_id'), $d),
            ], [['tanggal', 'desc'], ['doctor_id', 'asc'], ['no_antrian', 'asc']]))
            ->paginate(10)
            ->withQueryString();

        return view('visits.index', compact('visits'));
    }

    public function create(Request $request)
    {
        if ($this->pasienTanpaData($request)) {
            return redirect()->route('profile.edit')
                ->with('error', 'Lengkapi data pasien Anda terlebih dahulu sebelum mendaftar kunjungan.');
        }

        return view('visits.create', $this->dataForm($request, new Visit(['tanggal' => now()])));
    }

    public function store(VisitRequest $request)
    {
        $visit = DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['no_antrian'] = $this->nomorAntrian($data['doctor_id'], $data['tanggal']);
            $data['status'] = 'menunggu';

            return Visit::create($data);
        });

        Notifier::kunjunganBaru($visit, $request->user());

        return redirect()->route('visits.show', $visit)
            ->with('success', "Kunjungan berhasil didaftarkan. Nomor antrian Anda: {$visit->no_antrian}.");
    }

    public function show(Request $request, Visit $visit)
    {
        abort_unless($visit->dapatDilihatOleh($request->user()), 403);

        $visit->load(['patient', 'doctor', 'schedule', 'medicalRecord']);

        return view('visits.show', compact('visit'));
    }

    public function edit(Request $request, Visit $visit)
    {
        return view('visits.edit', $this->dataForm($request, $visit));
    }

    public function update(VisitRequest $request, Visit $visit)
    {
        DB::transaction(function () use ($request, $visit) {
            $data = $request->validated();

            // Dokter atau tanggal berubah -> nomor antrian dibuat ulang.
            if ($visit->doctor_id != $data['doctor_id'] || $visit->tanggal->toDateString() !== $data['tanggal']) {
                $data['no_antrian'] = $this->nomorAntrian($data['doctor_id'], $data['tanggal']);
            }

            $visit->update($data);
        });

        return redirect()->route('visits.show', $visit)->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Visit $visit)
    {
        if ($visit->medicalRecord()->exists()) {
            return redirect()->route('visits.index')
                ->with('error', 'Kunjungan sudah memiliki rekam medis. Hapus rekam medisnya terlebih dahulu.');
        }

        $visit->delete();

        return redirect()->route('visits.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }

    /** Ubah status: menunggu -> diperiksa (dokter/admin), batal (pasien/admin). "Selesai" otomatis dari rekam medis. */
    public function status(Request $request, Visit $visit)
    {
        abort_unless($visit->dapatDilihatOleh($request->user()), 403);

        $tujuan = $request->validate(['status' => ['required', 'in:diperiksa,batal']])['status'];

        abort_unless(in_array($tujuan, $visit->statusTujuan($request->user()), true), 403);

        $visit->update(['status' => $tujuan]);

        $tujuan === 'batal'
            ? Notifier::kunjunganBatal($visit, $request->user())
            : Notifier::kunjunganDiterima($visit, $request->user());

        $pesan = $tujuan === 'batal' ? 'Kunjungan berhasil dibatalkan.' : 'Status kunjungan diubah menjadi diperiksa.';

        return back()->with('success', $pesan);
    }

    private function dataForm(Request $request, Visit $visit): array
    {
        $user = $request->user();
        $admin = $user->hasRole('admin');

        return [
            'visit'      => $visit,
            'doctors'    => Doctor::with(['schedules' => fn ($q) => $q->orderBy('jam_mulai')])->orderBy('nama')->get(),
            'patients'   => $admin ? Patient::orderBy('nama')->get(['id', 'nama', 'no_rm']) : collect(),
            'pasienSaya' => $admin ? null : $user->patient,
        ];
    }

    private function pasienTanpaData(Request $request): bool
    {
        $user = $request->user();

        return ! $user->hasRole('admin') && $user->hasRole('pasien') && ! $user->patient;
    }

    /** Nomor urut berikutnya untuk dokter pada tanggal tersebut (panggil di dalam transaksi). */
    private function nomorAntrian($doctorId, $tanggal): int
    {
        $terakhir = Visit::where('doctor_id', $doctorId)
            ->whereDate('tanggal', $tanggal)
            ->lockForUpdate()
            ->max('no_antrian');

        return ((int) $terakhir) + 1;
    }
}
