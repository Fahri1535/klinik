{{-- Dipakai create & edit. Variabel: $medicine (Medicine) --}}
<div class="row">
  <div class="col-md-4">
    <x-form-field name="kode" label="Kode obat" :value="$medicine->kode" required placeholder="mis. OBT-013" autocomplete="off" />
  </div>
  <div class="col-md-8">
    <x-form-field name="nama" label="Nama obat" :value="$medicine->nama" required autocomplete="off" />
  </div>
  <div class="col-md-4">
    <x-form-field name="jenis" label="Jenis" :value="$medicine->jenis" placeholder="mis. Antibiotik" autocomplete="off" />
  </div>
  <div class="col-md-4">
    <x-form-field name="satuan" label="Satuan" :value="$medicine->satuan" required placeholder="tablet, kapsul, botol…" autocomplete="off" />
  </div>
  <div class="col-md-2">
    <x-form-field name="stok" label="Stok" type="number" min="0" :value="$medicine->stok" required />
  </div>
  <div class="col-md-2">
    <x-form-field name="harga" label="Harga (Rp)" type="number" min="0" :value="$medicine->harga" required />
  </div>
</div>
