{{-- Dipakai create & edit. Variabel: $record, $visit, $medicines, $rows --}}
<div class="alert alert-info mb-4" role="alert">
  <div class="row">
    <div class="col-md-4"><span class="text-secondary">Pasien</span><div class="fw-medium">{{ $visit->patient->nama }} ({{ $visit->patient->no_rm }})</div></div>
    <div class="col-md-4"><span class="text-secondary">Tanggal</span><div class="fw-medium">{{ $visit->tanggal->locale('id')->translatedFormat('j F Y') }} · Antrian #{{ $visit->no_antrian }}</div></div>
    <div class="col-md-4"><span class="text-secondary">Dokter</span><div class="fw-medium">{{ $visit->doctor->nama }}</div></div>
    <div class="col-12 mt-2"><span class="text-secondary">Keluhan</span><div>{{ $visit->keluhan ?: '-' }}</div></div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <x-form-field name="diagnosa" label="Diagnosa" required>
      <textarea id="diagnosa" name="diagnosa" rows="3"
                class="form-control @error('diagnosa') is-invalid @enderror">{{ old('diagnosa', $record->diagnosa) }}</textarea>
    </x-form-field>
  </div>
  <div class="col-md-6">
    <x-form-field name="tindakan" label="Tindakan">
      <textarea id="tindakan" name="tindakan" rows="3"
                class="form-control @error('tindakan') is-invalid @enderror">{{ old('tindakan', $record->tindakan) }}</textarea>
    </x-form-field>
  </div>
  <div class="col-md-6">
    <x-form-field name="catatan" label="Catatan">
      <textarea id="catatan" name="catatan" rows="3"
                class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan', $record->catatan) }}</textarea>
    </x-form-field>
  </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-2 mb-2">
  <h4 class="mb-0">Resep obat</h4>
  <button type="button" id="tambah-baris" class="btn btn-sm"><i class="ti ti-plus me-1"></i>Tambah obat</button>
</div>
<div class="text-secondary small mb-2">Stok obat berkurang otomatis saat rekam medis disimpan. Kosongkan bila tidak ada resep.</div>
@error('items')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

<div id="resep-rows">
  @foreach($rows as $i => $row)
    @include('medical_records._resep_row', ['i' => $i, 'row' => $row, 'medicines' => $medicines])
  @endforeach
</div>

<template id="resep-template">
  @include('medical_records._resep_row', ['i' => '__INDEX__', 'row' => [], 'medicines' => $medicines])
</template>

<script>
(function () {
  const wadah = document.getElementById('resep-rows');
  const templ = document.getElementById('resep-template').innerHTML;
  let n = 1000;

  document.getElementById('tambah-baris').addEventListener('click', function () {
    wadah.insertAdjacentHTML('beforeend', templ.replaceAll('__INDEX__', n++));
  });
  wadah.addEventListener('click', function (e) {
    const tombol = e.target.closest('.hapus-baris');
    if (tombol) tombol.closest('.resep-row').remove();
  });
})();
</script>
