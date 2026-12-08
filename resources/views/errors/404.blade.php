@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', 'Halaman tidak ditemukan')
@section('content')
<div class="empty">
  <div class="empty-header">404</div>
  <p class="empty-title">Halaman tidak ditemukan</p>
  <p class="empty-subtitle text-secondary">Alamat yang Anda buka tidak ada atau sudah dipindahkan.</p>
  <div class="empty-action">
    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" class="btn btn-primary">
      <i class="ti ti-arrow-left me-1"></i>Kembali ke Dashboard
    </a>
  </div>
</div>
@endsection
