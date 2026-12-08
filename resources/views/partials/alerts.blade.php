@if(session('success'))
  <div class="alert alert-success alert-dismissible" role="alert">
    <div class="d-flex"><i class="ti ti-circle-check me-2 fs-2"></i><div>{{ session('success') }}</div></div>
    <a class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></a>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible" role="alert">
    <div class="d-flex"><i class="ti ti-alert-circle me-2 fs-2"></i><div>{{ session('error') }}</div></div>
    <a class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></a>
  </div>
@endif

{{-- Pada layout guest, error validasi cukup tampil di bawah input (tampilkanError = false) --}}
@if(($tampilkanError ?? true) && isset($errors) && $errors->any())
  <div class="alert alert-danger alert-dismissible" role="alert">
    <div class="fw-bold mb-1">Data belum bisa disimpan. Periksa isian berikut:</div>
    <ul class="mb-0 ps-3">
      @foreach($errors->all() as $pesan)
        <li>{{ $pesan }}</li>
      @endforeach
    </ul>
    <a class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></a>
  </div>
@endif
