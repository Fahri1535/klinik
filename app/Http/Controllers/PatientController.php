<?php

namespace App\Http\Controllers;

use App\Http\Requests\PatientRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Hak akses diatur di routes/web.php:
    //   index, show              -> admin, dokter
    //   create, store, edit, update, destroy -> admin

    public function index(Request $request)
    {
        $patients = Patient::dapatDilihat($request->user())
            ->cari($request->query('q'))
            ->tap(fn ($q) => $this->urutkan($q, $request, [
                'no_rm' => 'no_rm', 'nama' => 'nama', 'jenis_kelamin' => 'jenis_kelamin',
                'tanggal_lahir' => 'tanggal_lahir', 'no_hp' => 'no_hp',
            ], [['nama', 'asc']]))
            ->paginate(12)
            ->withQueryString();

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create', [
            'patient' => new Patient(),
            'users'   => $this->akunTersedia(),
        ]);
    }

    public function store(PatientRequest $request)
    {
        $patient = Patient::create($request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function show(Request $request, Patient $patient)
    {
        // Dokter hanya boleh membuka pasien yang pernah dilayaninya.
        abort_unless($patient->dapatDilihatOleh($request->user()), 403);

        $patient->load('user');
        $visits = $patient->visits()->dapatDilihat($request->user())->with(['doctor', 'medicalRecord'])
            ->orderByDesc('tanggal')->orderByDesc('no_antrian')->limit(10)->get();

        return view('patients.show', compact('patient', 'visits'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', [
            'patient' => $patient,
            'users'   => $this->akunTersedia($patient),
        ]);
    }

    public function update(PatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient)
    {
        if ($patient->visits()->exists()) {
            return redirect()->route('patients.index')
                ->with('error', "Pasien {$patient->nama} tidak bisa dihapus karena sudah memiliki riwayat kunjungan.");
        }

        $nama = $patient->nama;
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', "Data pasien {$nama} berhasil dihapus.");
    }

    /** Akun berrole pasien yang belum terhubung ke pasien lain (plus akun milik pasien ini saat ubah). */
    private function akunTersedia(?Patient $patient = null)
    {
        return User::role('pasien')
            ->where(function ($q) use ($patient) {
                $q->whereDoesntHave('patient');
                if ($patient?->user_id) {
                    $q->orWhere('id', $patient->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }
}
