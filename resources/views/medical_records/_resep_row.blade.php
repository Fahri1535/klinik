{{-- Satu baris resep. Variabel: $i (indeks), $row (array), $medicines --}}
<div class="resep-row border rounded p-2 mb-2">
  <div class="row g-2 align-items-start">
    <div class="col-md-5">
      <select name="items[{{ $i }}][medicine_id]" class="form-select @if($errors->has("items.$i.medicine_id")) is-invalid @endif">
        <option value="">Pilih obat</option>
        @foreach($medicines as $m)
          <option value="{{ $m->id }}" @selected((string) ($row['medicine_id'] ?? '') === (string) $m->id)>
            {{ $m->nama }} (stok {{ $m->stok }} {{ $m->satuan }})
          </option>
        @endforeach
      </select>
      @error("items.$i.medicine_id")<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
      <input type="number" min="1" name="items[{{ $i }}][jumlah]" value="{{ $row['jumlah'] ?? '' }}" placeholder="Jumlah"
             class="form-control @if($errors->has("items.$i.jumlah")) is-invalid @endif">
      @error("items.$i.jumlah")<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <input type="text" name="items[{{ $i }}][aturan_pakai]" value="{{ $row['aturan_pakai'] ?? '' }}"
             placeholder="Aturan pakai, mis. 3 x 1 sesudah makan" class="form-control">
    </div>
    <div class="col-md-1 text-md-end">
      <button type="button" class="btn btn-outline-danger btn-icon hapus-baris" title="Hapus baris">
        <i class="ti ti-trash"></i>
      </button>
    </div>
  </div>
</div>
