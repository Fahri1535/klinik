<?php

namespace App\Http\Controllers;

use App\Http\Requests\DoctorRequest;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // index -> admin, dokter, pasien | create, store, edit, update, destroy -> admin (lihat routes/web.php)

    public function index(Request $request)
    {
        $doctors = Doctor::with('user')
            ->dapatDilihat($request->user())
            ->cari($request->query('q'))
            ->tap(fn ($q) => $this->urutkan($q, $request, [
                'nama' => 'nama', 'spesialisasi' => 'spesialisasi', 'no_str' => 'no_str', 'no_hp' => 'no_hp',
                'akun' => fn ($q, $d) => $q->orderBy(\App\Models\User::select('email')->whereColumn('users.id', 'doctors.user_id'), $d),
            ], [['nama', 'asc']]))
            ->paginate(12)
            ->withQueryString();

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create', [
            'doctor' => new Doctor(),
            'users'  => $this->akunTersedia(),
        ]);
    }

    public function store(DoctorRequest $request)
    {
        Doctor::create($request->validated());

        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', [
            'doctor' => $doctor,
            'users'  => $this->akunTersedia($doctor),
        ]);
    }

    public function update(DoctorRequest $request, Doctor $doctor)
    {
        $doctor->update($request->validated());

        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->visits()->exists()) {
            return redirect()->route('doctors.index')
                ->with('error', "Dokter {$doctor->nama} tidak bisa dihapus karena sudah memiliki data kunjungan.");
        }

        $nama = $doctor->nama;
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', "Data dokter {$nama} berhasil dihapus.");
    }

    /** Akun berrole dokter yang belum terhubung (plus akun milik dokter ini saat ubah). */
    private function akunTersedia(?Doctor $doctor = null)
    {
        return User::role('dokter')
            ->where(function ($q) use ($doctor) {
                $q->whereDoesntHave('doctor');
                if ($doctor?->user_id) {
                    $q->orWhere('id', $doctor->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }
}
