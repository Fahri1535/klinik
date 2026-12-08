<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicalRecordRequest;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Visit;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MedicalRecordController extends Controller
{
    // index, show -> admin, dokter, pasien (dibatasi per role)
    // create, store, edit, update, destroy -> dokter (hanya kunjungan miliknya)

    public function index(Request $request)
    {
        $user = $request->user();
        $kata = trim((string) $request->query('q'));

        $records = MedicalRecord::with(['visit.patient', 'visit.doctor'])->withCount('prescriptions')
            ->whereHas('visit', fn ($q) => $q->dapatDilihat($user))
            ->when($kata !== '', function ($q) use ($kata) {
                $q->where(function ($w) use ($kata) {
                    $w->where('diagnosa', 'like', "%{$kata}%")
                      ->orWhereHas('visit.patient', fn ($p) => $p->cari($kata));
                });
            })
            ->tap(fn ($q) => $this->urutkan($q, $request, [
                'diagnosa' => 'diagnosa',
                'tanggal' => fn ($q, $d) => $q->orderBy(\App\Models\Visit::select('tanggal')->whereColumn('visits.id', 'medical_records.visit_id'), $d),
                'pasien' => fn ($q, $d) => $q->orderBy(\App\Models\Patient::select('patients.nama')->join('visits', 'visits.patient_id', '=', 'patients.id')->whereColumn('visits.id', 'medical_records.visit_id'), $d),
                'dokter' => fn ($q, $d) => $q->orderBy(\App\Models\Doctor::select('doctors.nama')->join('visits', 'visits.doctor_id', '=', 'doctors.id')->whereColumn('visits.id', 'medical_records.visit_id'), $d),
            ], [['id', 'desc']]))
            ->paginate(10)
            ->withQueryString();

        return view('medical_records.index', compact('records'));
    }

    public function create(Request $request)
    {
        $visit = Visit::with(['patient', 'doctor', 'schedule', 'medicalRecord'])->findOrFail($request->query('visit'));
        $this->pastikanBisaDiperiksa($request, $visit);

        if ($visit->medicalRecord) {
            return redirect()->route('medical-records.edit', $visit->medicalRecord);
        }

        return view('medical_records.create', [
            'record'    => new MedicalRecord(),
            'visit'     => $visit,
            'medicines' => Medicine::orderBy('nama')->get(),
            'rows'      => old('items', []),
        ]);
    }

    public function store(MedicalRecordRequest $request)
    {
        $visit = Visit::findOrFail($request->validated('visit_id'));
        $this->pastikanBisaDiperiksa($request, $visit);

        $record = DB::transaction(function () use ($request, $visit) {
            $record = MedicalRecord::create($request->safe()->only(['visit_id', 'diagnosa', 'tindakan', 'catatan']));
            $this->simpanResep($record, $request->validated('items', []));
            $visit->update(['status' => 'selesai']);

            return $record;
        });

        Notifier::rekamMedis($record, $request->user());

        return redirect()->route('medical-records.show', $record)
            ->with('success', 'Rekam medis berhasil disimpan. Kunjungan ditandai selesai.');
    }

    public function show(Request $request, MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['visit.patient', 'visit.doctor', 'visit.schedule', 'prescriptions.medicine']);
        abort_unless($medicalRecord->visit->dapatDilihatOleh($request->user()), 403);

        return view('medical_records.show', ['record' => $medicalRecord]);
    }

    public function edit(Request $request, MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['visit.patient', 'visit.doctor', 'visit.schedule', 'prescriptions']);
        $this->pastikanMilikDokter($request, $medicalRecord);

        $rows = old('items', $medicalRecord->prescriptions->map(fn ($p) => [
            'medicine_id'  => $p->medicine_id,
            'jumlah'       => $p->jumlah,
            'aturan_pakai' => $p->aturan_pakai,
        ])->all());

        return view('medical_records.edit', [
            'record'    => $medicalRecord,
            'visit'     => $medicalRecord->visit,
            'medicines' => Medicine::orderBy('nama')->get(),
            'rows'      => $rows,
        ]);
    }

    public function update(MedicalRecordRequest $request, MedicalRecord $medicalRecord)
    {
        $this->pastikanMilikDokter($request, $medicalRecord->load('visit'));

        DB::transaction(function () use ($request, $medicalRecord) {
            $medicalRecord->update($request->safe()->only(['diagnosa', 'tindakan', 'catatan']));
            $this->simpanResep($medicalRecord, $request->validated('items', []));
        });

        return redirect()->route('medical-records.show', $medicalRecord)
            ->with('success', 'Rekam medis berhasil diperbarui.');
    }

    public function destroy(Request $request, MedicalRecord $medicalRecord)
    {
        $this->pastikanMilikDokter($request, $medicalRecord->load('visit'));

        DB::transaction(function () use ($medicalRecord) {
            // Kembalikan stok obat dan buka kembali status kunjungan.
            foreach ($medicalRecord->prescriptions()->get() as $p) {
                Medicine::whereKey($p->medicine_id)->increment('stok', $p->jumlah);
            }
            $medicalRecord->visit->update(['status' => 'diperiksa']);
            $medicalRecord->delete();
        });

        return redirect()->route('medical-records.index')->with('success', 'Rekam medis berhasil dihapus.');
    }

    /** Ganti seluruh resep: stok lama dikembalikan, stok baru dikurangi. Batal bila stok tidak cukup. */
    private function simpanResep(MedicalRecord $record, array $items): void
    {
        foreach ($record->prescriptions()->get() as $lama) {
            Medicine::whereKey($lama->medicine_id)->increment('stok', $lama->jumlah);
        }
        $record->prescriptions()->delete();

        foreach (array_values($items) as $i => $item) {
            $obat = Medicine::lockForUpdate()->find($item['medicine_id']);

            if ($obat->stok < $item['jumlah']) {
                throw ValidationException::withMessages([
                    "items.$i.jumlah" => "Stok {$obat->nama} tidak cukup (tersisa {$obat->stok} {$obat->satuan}).",
                ]);
            }

            $sebelum = $obat->stok;
            $obat->decrement('stok', $item['jumlah']);

            // Beri tahu admin saat stok baru saja melewati batas menipis.
            if ($sebelum >= Medicine::STOK_MENIPIS && $obat->stok < Medicine::STOK_MENIPIS) {
                Notifier::stokMenipis($obat);
            }
            $record->prescriptions()->create([
                'medicine_id'  => $obat->id,
                'jumlah'       => $item['jumlah'],
                'aturan_pakai' => $item['aturan_pakai'] ?? null,
            ]);
        }
    }

    private function pastikanBisaDiperiksa(Request $request, Visit $visit): void
    {
        abort_unless($request->user()->doctor?->id === $visit->doctor_id, 403);
        abort_if($visit->status === 'batal', 403, 'Kunjungan ini sudah dibatalkan.');
    }

    private function pastikanMilikDokter(Request $request, MedicalRecord $record): void
    {
        abort_unless($request->user()->doctor?->id === $record->visit->doctor_id, 403);
    }
}
