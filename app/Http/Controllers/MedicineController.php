<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicineRequest;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    // index -> admin, dokter | create, store, edit, update, destroy -> admin

    public function index(Request $request)
    {
        $medicines = Medicine::cari($request->query('q'))
            ->when($request->query('stok') === 'menipis', fn ($q) => $q->menipis())
            ->tap(fn ($q) => $this->urutkan($q, $request, [
                'kode' => 'kode', 'nama' => 'nama', 'jenis' => 'jenis', 'satuan' => 'satuan', 'stok' => 'stok', 'harga' => 'harga',
            ], [['nama', 'asc']]))
            ->paginate(12)
            ->withQueryString();

        return view('medicines.index', compact('medicines'));
    }

    public function create()
    {
        return view('medicines.create', ['medicine' => new Medicine(['stok' => 0, 'harga' => 0])]);
    }

    public function store(MedicineRequest $request)
    {
        Medicine::create($request->validated());

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Medicine $medicine)
    {
        return view('medicines.edit', compact('medicine'));
    }

    public function update(MedicineRequest $request, Medicine $medicine)
    {
        $medicine->update($request->validated());

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine)
    {
        if ($medicine->exists && \App\Models\Prescription::where('medicine_id', $medicine->id)->exists()) {
            return redirect()->route('medicines.index')
                ->with('error', "Obat {$medicine->nama} tidak bisa dihapus karena sudah dipakai pada resep.");
        }

        $nama = $medicine->nama;
        $medicine->delete();

        return redirect()->route('medicines.index')->with('success', "Data obat {$nama} berhasil dihapus.");
    }
}
